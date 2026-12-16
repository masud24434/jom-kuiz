# 07 — Development and Testing Plan

## 1. Development principles

- Implement one milestone at a time.
- Keep Laravel and React in one repository.
- Write tests alongside features.
- Do not build advanced features before the live quiz loop works.
- Keep the documentation updated when requirements change.
- Never deploy untested game-scoring or authorization changes.

## 2. Milestones

### Milestone 0 — Project foundation
- Create Laravel project.
- Add React + Vite integration.
- Configure formatting, environment example and Git.
- Add health check and basic application layout.
- Confirm frontend and backend work on same origin.

**Done when:** clean install and local development startup work.

### Milestone 1 — Authentication and roles
- Host/admin login and logout.
- Sanctum SPA authentication.
- Admin middleware/policies.
- Admin can create, disable and manage host accounts.
- No public host registration.

**Done when:** admin and host access are separated and tested.

### Milestone 2 — Quiz management
- Migrations and Eloquent relationships.
- Host-owned quiz CRUD.
- Question CRUD and ordering.
- Multiple-choice validation.
- True/False validation.
- Quiz preview.

**Done when:** hosts can only manage their own quizzes and all question rules are enforced.

### Milestone 3 — Game creation and lobby
- Create game session from a published quiz.
- Generate six-digit PIN.
- Participant join by PIN and nickname.
- Capacity check up to 100.
- Lobby participant list and presence.
- Secure reconnect token.

**Done when:** participants can join, duplicate names are rejected and the 101st join is refused.

### Milestone 4 — Game control and display
- Host control screen.
- Separate read-only presentation screen.
- Start game and question.
- Server-side question deadlines.
- Question transitions and game end.

**Done when:** host controls the game and presentation clients receive safe updates.

### Milestone 5 — Answers and scoring
- Participant answer UI.
- Answer endpoint and validation.
- Duplicate/late answer protection.
- Server-side correctness and scoring.
- Answer reveal and leaderboard.
- Final results saved.

**Done when:** scoring tests pass and clients cannot manipulate scores.

### Milestone 6 — Reconnection and hardening
- Restore participant session.
- Recover current game/question state.
- Handle host refresh/reconnect.
- Handle browser/network interruptions.
- Improve logging and error handling.

**Done when:** reconnect does not duplicate players or answers.

### Milestone 7 — Load testing and deployment
- Simulate 100 participants in one game.
- Test simultaneous joins and answers.
- Test multiple simultaneous games.
- Deploy to VPS.
- Configure TLS, backups, monitoring and process supervision.
- Run production smoke tests.

**Done when:** target load test passes on the production-like server and recovery procedures are documented.

## 3. Test matrix

### Authorization
- Host A cannot read/update/delete Host B's quiz.
- Host A cannot control Host B's game.
- Participant cannot call host control endpoints.
- Presentation display cannot start/end a game.
- Disabled host cannot sign in.

### Quiz validation
- Multiple-choice question requires 2–4 options.
- Exactly one option must be correct.
- True/False question has exactly two options.
- Invalid question type is rejected.
- Timer is within configured limits.

### Joining
- Valid PIN and nickname joins.
- Invalid/finished PIN rejected.
- Duplicate nickname in same game rejected case-insensitively.
- Same nickname may be used in a different game.
- 100th player can join.
- 101st player rejected.
- Concurrent join requests cannot exceed capacity.

### Answering
- Correct answer awards expected points.
- Incorrect answer awards zero.
- Answer for another question rejected.
- Answer before question starts rejected.
- Late answer rejected.
- Duplicate answer rejected.
- Option belonging to another question rejected.
- Client-supplied score/correctness fields ignored.
- No correct answer leaked before question close.

### Game lifecycle
- Waiting → playing → finished works.
- Invalid state transitions rejected.
- Host cannot advance a finished game.
- Two simultaneous games remain isolated.
- Leaderboard ordering is deterministic.
- Results persist after application restart.

### Reconnection
- Valid token restores same player.
- Invalid token rejected.
- Reconnect does not create a second player.
- Previously submitted answer remains submitted.
- Participant receives current safe game state.

### Load tests
Run in a staging environment with simulated browser/WebSocket clients:
- 100 clients join one lobby.
- 100 clients receive question event.
- 100 clients submit answers within a short time window.
- Leaderboard broadcast to all clients.
- Multiple games run concurrently.
- Observe CPU, RAM, response latency, database locks, Redis and WebSocket stability.

Use a load-testing tool such as k6 or an equivalent WebSocket-capable tool. Define acceptable latency thresholds before the test and record the results. Do not treat a successful HTTP-only test as proof that WebSockets can support the target.

## 4. Suggested first AI-coding prompt

> Read all Markdown files in the `documentation` folder. Treat `README.md` and `01-product-requirements.md` as the product source of truth. Do not implement the whole application at once. Start with Milestone 0 only. First inspect the current workspace and report whether it is empty or contains an existing project. Then propose the exact setup commands and files you intend to create. Do not overwrite existing files. Wait for my approval before making changes.

## 5. Prompt template for later milestones

> Read the project documentation and inspect the existing code. Implement Milestone [N] only from `07-development-and-testing-plan.md`. Follow the database, API, authorization and WebSocket contracts. Before editing, summarize the files to add/change and any assumptions. Do not modify unrelated modules. Add or update automated tests, run the relevant test suite, and report changed files, commands run, test results and remaining issues. Do not claim tests passed unless they were actually run.
