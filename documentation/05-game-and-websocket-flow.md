# 05 — Game Lifecycle, Scoring and WebSocket Contracts

## 1. Game state machine

Allowed game states:

- `waiting`: PIN is active; participants may join.
- `playing`: game has started; questions can be opened and answered.
- `finished`: no more answers or control transitions.
- `cancelled`: host cancelled before completion.

Question state can be derived from the game session:
- `not_started`
- `active`
- `closed`

Reject invalid transitions. For example, a finished game cannot start another question.

## 2. Lifecycle

1. Host creates a session from a published quiz.
2. Backend generates a six-digit PIN and sets status `waiting`.
3. Participants join with PIN and nickname.
4. Host starts the game; status becomes `playing`.
5. Host starts the first question.
6. Backend records `question_started_at` and `question_ends_at`.
7. Backend broadcasts the safe question payload.
8. Participants submit answers.
9. Backend validates each answer and stores it.
10. At deadline or host advance, backend closes the question.
11. Backend calculates/reconciles results and broadcasts answer reveal.
12. Backend broadcasts leaderboard.
13. Host starts next question or ends game.
14. Final results are persisted and game status becomes `finished`.

The server must not rely on the host browser's clock or a participant's clock.

## 3. Scoring proposal

For v1, use a simple speed-based score:

- Incorrect answer: 0.
- No answer: 0.
- Correct answer: score based on time remaining.
- Maximum question points: default 1000.

Suggested formula:

`points = round(max_points * max(0, remaining_ms) / question_duration_ms)`

Clamp the result between 0 and `max_points`. If a correct answer arrives at the deadline, it may receive 0. Decide whether a minimum positive score is desired before implementation.

Use server receipt time:
- `elapsed_ms = answer_received_at - question_started_at`
- `remaining_ms = max(0, question_duration_ms - elapsed_ms)`

The exact formula is a product choice; keep it in `ScoringService` so it can be changed without rewriting controllers.

## 4. Answer acceptance algorithm

For each answer request:
1. Authenticate participant using their secure participant session.
2. Load/lock the game session and confirm it is `playing`.
3. Confirm the submitted question is the active question.
4. Confirm server time is earlier than `question_ends_at`.
5. Confirm selected option belongs to the active question.
6. Check the player has not already answered this question.
7. Determine correctness on the server.
8. Calculate points on the server.
9. Insert answer and update player score in one database transaction.
10. Broadcast answer-count update to host/display as appropriate.

Use unique database constraint `(game_player_id, question_id)` as final duplicate protection. Never accept `is_correct`, `points_awarded`, `response_time_ms` or player identity from the client.

## 5. Reverb channels

Use private/presence channels with authorization callbacks.

Suggested channel names:
- `game.{gameId}.players` — presence or player count updates.
- `game.{gameId}.display` — safe presentation updates.
- `game.{gameId}.host` — host-only updates.
- `game.{gameId}.leaderboard` — leaderboard snapshots or updates.
- `participant.{playerId}` — optional private participant feedback.

Do not expose host-only data on public channels. Verify channel authorization for each connection.

## 6. Event contracts

Use versioned, consistent payloads. Examples below are conceptual JSON contracts; never include secrets.

### `PlayerJoined`
```json
{
  "game_id": 123,
  "player_count": 18,
  "nickname": "Alex"
}
```
Send nickname only to host/lobby views if appropriate. Do not broadcast reconnect credentials.

### `QuestionStarted`
```json
{
  "game_id": 123,
  "question": {
    "id": 55,
    "text": "Which answer is correct?",
    "type": "multiple_choice",
    "number": 2,
    "total": 10,
    "options": [
      {"id": 1, "text": "Option A"},
      {"id": 2, "text": "Option B"}
    ]
  },
  "started_at": "2026-01-01T10:00:00Z",
  "ends_at": "2026-01-01T10:00:20Z"
}
```
No correctness information in this event.

### `AnswerCountUpdated`
```json
{
  "game_id": 123,
  "question_id": 55,
  "answer_count": 14,
  "player_count": 18
}
```

### `QuestionEnded`
```json
{
  "game_id": 123,
  "question_id": 55,
  "correct_option_id": 2,
  "answer_distribution": [
    {"option_id": 1, "count": 4},
    {"option_id": 2, "count": 10}
  ]
}
```
This event is sent only after the question is closed.

### `LeaderboardUpdated`
```json
{
  "game_id": 123,
  "entries": [
    {"rank": 1, "nickname": "Alex", "score": 1800},
    {"rank": 2, "nickname": "Sam", "score": 1500}
  ]
}
```

### `GameFinished`
```json
{
  "game_id": 123,
  "finished_at": "2026-01-01T10:05:00Z",
  "final_rankings": []
}
```

## 7. Reconnection

- Generate a cryptographically secure random participant token at join.
- Return the raw token once to the participant client.
- Store only a strong hash of the token in MySQL.
- On reconnect, participant presents the token over HTTPS.
- Compare securely against stored hash.
- Re-authorize access only to that participant's game.
- Return a safe snapshot: game status, active question if any, whether this player has answered, and current leaderboard if revealed.
- Do not create a new player record when reconnecting.
- Expire or invalidate reconnect credentials after the game and retention period.

## 8. Countdown and automatic closure

Use a server-side scheduled job or a robust delayed job to close questions at the deadline. Also validate the deadline synchronously on every answer request, so a delayed scheduler cannot permit late answers.

The host may close/advance early. The backend must atomically close the question so two simultaneous close requests do not double-award points or duplicate events.

## 9. Concurrency considerations

- Use transactions and row locks for critical state transitions.
- Use database unique constraints for duplicate answer protection.
- Redis can hold ephemeral state, but MySQL remains the durable source for accepted answers and final results.
- Broadcast after a successful commit, not before.
- Consider queueing non-critical broadcasts, but ensure question delivery and answer acceptance remain reliable.
- Test simultaneous joins at capacity and simultaneous answer submissions.
