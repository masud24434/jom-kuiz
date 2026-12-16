# 01 — Product Requirements

## 1. Product goal

Build a private, browser-based live quiz platform. A host prepares a quiz, starts a game, shares a PIN, and displays questions on a laptop/projector. Participants join from phones and submit answers. The server scores answers and updates the leaderboard in real time.

The first release is an MVP. Reliability and correct game behaviour take priority over visual polish and advanced features.

## 2. User roles

### Administrator
- Sign in to the admin area.
- Create, activate, deactivate and reset host accounts.
- View host account list.
- Set the maximum players allowed per game (system default 100; hard ceiling 100 in v1).
- View basic system/game diagnostics where appropriate.
- Does not need a public registration flow.

### Host
- Sign in.
- Create, list, edit and delete their own quizzes.
- Add, edit, reorder and remove questions and options.
- Preview a quiz.
- Start a game from one of their quizzes.
- See the game PIN and participant lobby.
- Start, advance and end the game.
- See the current question and live participant count.
- View completed game results and history for their own games.

### Participant
- No account required.
- Enter a game PIN and nickname.
- Join a waiting lobby.
- Answer active questions from a phone browser.
- See answer feedback after the question closes.
- See leaderboard updates.
- Reconnect to the same game using a secure participant session token.

### Presentation display
- Read-only screen opened by the host.
- Shows PIN/lobby, active question, timer, answer reveal, leaderboard and final results.
- Must not reveal the correct answer before the question is closed.
- Does not expose host controls.

## 3. MVP feature scope

### Included
- Host authentication and administrator-managed host accounts.
- Host-owned quizzes.
- Multiple-choice questions with 2–4 options and exactly one correct option.
- True/False questions with exactly two options.
- Per-question timer (configurable, e.g. 5–120 seconds; exact range can be adjusted).
- Six-digit game PIN.
- Participant nickname.
- Up to 100 participants per game.
- Multiple game sessions can coexist, subject to server capacity.
- Host controls: start game, start question, advance, end game.
- Real-time question delivery and answer submission.
- Server-side answer validation and scoring.
- Leaderboard and final results.
- Reconnection support.
- Game history and saved answers/results.
- Responsive phone participant interface and laptop presentation interface.

### Not included in v1
- Image/audio/video questions.
- Polls, open-ended questions or team mode.
- Quiz marketplace or public quiz discovery.
- Quiz sharing between hosts.
- Excel import/export.
- Payments, subscriptions or billing.
- Native Android/iOS apps.
- Advanced analytics.
- Custom themes and elaborate sound effects.

## 4. Core user journeys

### Host journey
1. Host signs in.
2. Host creates a quiz and adds questions.
3. Host launches a game from the quiz.
4. Server creates a unique active PIN.
5. Host opens the presentation display and shares PIN/QR code.
6. Participants join the lobby.
7. Host starts the game and starts each question.
8. Host advances after the answer reveal/leaderboard.
9. Host ends the game.
10. Results are saved and available in game history.

### Participant journey
1. Participant opens the join page.
2. Participant enters the PIN and nickname.
3. Server validates the game is joinable and capacity is available.
4. Server creates a participant record and returns a secure reconnect token.
5. Participant waits for the host.
6. Participant receives each active question.
7. Participant submits one answer before the server deadline.
8. Participant sees feedback and leaderboard.
9. If disconnected, participant reconnects using the token.
10. Participant sees final results when the game ends.

## 5. Functional rules

- A host can only manage their own quizzes and games.
- A participant can only join a game in `waiting` state.
- A game cannot exceed its configured capacity, never above 100 in v1.
- Nicknames must be unique within a game, compared case-insensitively.
- PINs must be unique among active games. Expired/finished PINs may be reused only after a safety retention period.
- A participant may submit at most one answer per question.
- The server determines whether an answer is correct and how many points are awarded.
- The server's question deadline is authoritative; browser countdowns are visual only.
- No correct answer is sent to participants or display clients before the question closes.
- A host action must be authorized against the host who owns the game.
- Ending a game prevents further answer submissions.
- Deleting a quiz that has historical games should be restricted or use soft deletion so historical results remain consistent.

## 6. Non-functional requirements

- Support 100 connected participants in one game after load testing.
- Design for multiple concurrent games; total capacity must be load-tested separately.
- Use HTTPS in production.
- Use server-side authorization and validation.
- Avoid trusting client-supplied scores, correctness flags or timers.
- Use database transactions for answer acceptance and scoring-sensitive operations.
- Use Redis for ephemeral game state, cache, queues and rate limiting where appropriate.
- Store final results durably in MySQL.
- Provide useful logs for game start/stop, question transitions and failures.
- Work on current desktop and mobile browsers.

## 7. Acceptance criteria

A release candidate is not complete until:
- Admin can create and deactivate hosts.
- Two hosts cannot access each other's private quizzes or games.
- Hosts can create both supported question types.
- A host can launch a game and participants can join by PIN.
- The 101st participant is rejected when the game limit is 100.
- 100 participants can receive a question and submit answers in load testing.
- Duplicate and late answers are rejected.
- Scoring is calculated by the backend.
- Leaderboard updates are consistent for all clients.
- Participants can reconnect without creating duplicate player records.
- Host controls are unavailable to presentation and participant clients.
- Game results remain available after the game ends and the server restarts.
