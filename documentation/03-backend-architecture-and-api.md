# 03 — Laravel Backend Architecture and API

## 1. Repository approach

Use one Laravel repository. React/Vite source lives under `resources/js`; Laravel serves the built frontend and API from the same origin.

Suggested high-level structure:

```text
app/
  Events/
    Game/
      PlayerJoined.php
      QuestionStarted.php
      AnswerReceived.php
      QuestionEnded.php
      LeaderboardUpdated.php
      GameFinished.php
  Http/
    Controllers/
      Api/
        AuthController.php
        Admin/
          HostManagementController.php
        Host/
          QuizController.php
          QuestionController.php
          GameController.php
        Participant/
          JoinGameController.php
          ParticipantAnswerController.php
          ParticipantSessionController.php
    Middleware/
    Requests/
      Admin/
      Host/
      Participant/
  Models/
    User.php
    Quiz.php
    Question.php
    QuestionOption.php
    GameSession.php
    GamePlayer.php
    PlayerAnswer.php
  Policies/
    QuizPolicy.php
    GameSessionPolicy.php
  Services/
    Game/
      GamePinService.php
      GameLifecycleService.php
      AnswerSubmissionService.php
      ScoringService.php
      LeaderboardService.php
      ParticipantReconnectService.php
resources/
  js/
    app.jsx
    pages/
    components/
    layouts/
    hooks/
    services/
routes/
  api.php
  web.php
database/
  migrations/
  seeders/
tests/
```

Keep controllers thin. Put game rules in services so they can be tested independently.

## 2. Authentication

Use Laravel Sanctum's first-party SPA cookie authentication because the frontend and backend are served from the same domain.

- Hosts/admins sign in with email and password.
- Use CSRF protection.
- Apply authentication middleware to host/admin routes.
- Use role middleware or policies for admin-only operations.
- Do not create public host registration.
- Participants are not normal Laravel users; they have game-player records and short-lived/reconnect credentials.

If frontend and backend are later moved to different domains, revisit Sanctum's stateful-domain and CORS configuration.

## 3. Authorization

Use Laravel policies:
- `QuizPolicy`: owner can view/update/delete; admin may manage as an explicit administrative permission.
- `GameSessionPolicy`: only owning host or admin can control a session.
- Never rely on hiding buttons in React as authorization.
- Scope host queries by authenticated `user_id`.
- Validate that a game belongs to the quiz owner before launching it.

## 4. API conventions

Use JSON responses and consistent HTTP status codes. Validate all input with Form Requests. Example response envelope:

```json
{
  "data": {},
  "message": "Optional human-readable message"
}
```

Validation errors should use Laravel's standard 422 response. Do not expose stack traces in production.

## 5. Host/admin API outline

### Authentication
- `GET /sanctum/csrf-cookie` — initialize CSRF cookie.
- `POST /api/auth/login`
- `POST /api/auth/logout`
- `GET /api/auth/me`

### Administrator
- `GET /api/admin/hosts`
- `POST /api/admin/hosts`
- `GET /api/admin/hosts/{host}`
- `PATCH /api/admin/hosts/{host}`
- `POST /api/admin/hosts/{host}/reset-password` or a secure reset flow

### Host quizzes
- `GET /api/host/quizzes`
- `POST /api/host/quizzes`
- `GET /api/host/quizzes/{quiz}`
- `PATCH /api/host/quizzes/{quiz}`
- `DELETE /api/host/quizzes/{quiz}`

### Host questions
- `POST /api/host/quizzes/{quiz}/questions`
- `PATCH /api/host/questions/{question}`
- `DELETE /api/host/questions/{question}`
- `POST /api/host/quizzes/{quiz}/questions/reorder`

### Host games
- `POST /api/host/quizzes/{quiz}/games` — create waiting session and PIN.
- `GET /api/host/games/{game}`
- `POST /api/host/games/{game}/start`
- `POST /api/host/games/{game}/start-question`
- `POST /api/host/games/{game}/next-question`
- `POST /api/host/games/{game}/end`
- `GET /api/host/games/{game}/results`

Host control endpoints must be authorized and idempotent where practical. Reject invalid state transitions.

## 6. Participant API outline

- `POST /api/games/join` — PIN + nickname; returns participant session and safe game state.
- `GET /api/participant/session` — restore participant session.
- `POST /api/participant/answer` — submit one selected option.
- `POST /api/participant/heartbeat` — optional last-seen update if presence events alone are insufficient.
- `POST /api/participant/leave` — optional explicit leave.

Participant answer endpoint must derive player identity from the participant session credential, not trust a client-supplied `game_player_id`.

## 7. Presentation API / data

Presentation display should receive a safe read-only view of game state. Use a signed, scoped display token or a protected display session created by the host. Do not expose host control endpoints to this client.

Safe question payload before close:
- question id
- question text
- question type
- timer/deadline
- option ids and option text
- question number / total questions

After close, reveal:
- correct option id
- answer counts or percentages
- leaderboard snapshot

Never send `is_correct` to participant or display clients before the reveal event.

## 8. Validation rules

- Quiz title required, max length 180.
- Question text required.
- Type must be `multiple_choice` or `true_false`.
- Multiple choice: 2–4 options, exactly one correct.
- True/False: exactly two options, exactly one correct.
- Timer within configured bounds.
- PIN exactly six numeric digits.
- Nickname length 1–40, trim whitespace, reject empty and reserved/system names if desired.
- Maximum players integer 1–100.
- Selected option must belong to the active question.
- Answer must be submitted while the question is active and before deadline.

## 9. Transactions and concurrency

- Join: lock or otherwise safely serialize capacity checks so two simultaneous join requests cannot both claim the final seat.
- Answer: transaction + unique `(game_player_id, question_id)` constraint. Treat duplicate unique-key errors as already answered.
- Question transition: lock game session row and validate expected current state.
- Score update: compute server-side and update player totals atomically with answer insertion.
- Avoid trusting client timestamps.
- Use a server timestamp for answer receipt. For response time, compare server receipt time to server question start time.

## 10. Rate limiting

Apply rate limits to:
- Login attempts.
- PIN lookup/join attempts.
- Nickname attempts.
- Answer submissions.
- Reconnect attempts.
- Host game-control endpoints.

Avoid overly aggressive limits that block a legitimate class joining together. Use a combination of IP and game/session identifiers where appropriate.

## 11. Background work

Use Laravel queues with Redis for non-critical work:
- Final result aggregation if needed.
- Cleanup of expired temporary game state.
- Notifications or reports in future versions.

Do not queue answer acceptance in a way that allows the answer to arrive after the deadline and still count. The answer acceptance decision must be made synchronously by the application.
