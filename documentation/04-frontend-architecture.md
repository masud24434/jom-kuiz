# 04 — React Frontend Architecture

## 1. Frontend approach

Use React + Vite within the Laravel repository (`resources/js`). Use React Router if a client-side router is needed. Use Laravel Sanctum for host authentication and a small API client wrapper for HTTP requests.

Use Laravel Echo with the Reverb broadcaster for WebSocket subscriptions. Keep the participant and presentation experiences lightweight.

## 2. Suggested structure

```text
resources/js/
  app.jsx
  routes/
    AppRoutes.jsx
  layouts/
    AuthLayout.jsx
    HostLayout.jsx
    AdminLayout.jsx
    ParticipantLayout.jsx
    DisplayLayout.jsx
  pages/
    auth/
      LoginPage.jsx
    admin/
      HostListPage.jsx
      HostCreatePage.jsx
    host/
      DashboardPage.jsx
      QuizListPage.jsx
      QuizCreatePage.jsx
      QuizEditPage.jsx
      GameLobbyPage.jsx
      GameControlPage.jsx
      GameResultsPage.jsx
    participant/
      JoinPage.jsx
      WaitingRoomPage.jsx
      AnswerPage.jsx
      ParticipantResultPage.jsx
    display/
      GameDisplayPage.jsx
  components/
    quiz/
      QuizForm.jsx
      QuestionEditor.jsx
      MultipleChoiceEditor.jsx
      TrueFalseEditor.jsx
    game/
      GamePin.jsx
      PlayerList.jsx
      QuestionCard.jsx
      CountdownTimer.jsx
      AnswerButtons.jsx
      AnswerReveal.jsx
      Leaderboard.jsx
      FinalPodium.jsx
  hooks/
    useGameChannel.js
    useParticipantSession.js
    useCountdown.js
  services/
    api.js
    echo.js
```

## 3. Route map

### Public
- `/login` — host/admin login.
- `/join` — participant enters PIN and nickname.
- `/play/:pin` — participant game experience after joining.

### Host (authenticated)
- `/host` — dashboard.
- `/host/quizzes` — quiz list.
- `/host/quizzes/create` — create quiz.
- `/host/quizzes/:id/edit` — edit quiz.
- `/host/games/:id` — host game controls.
- `/host/games/:id/results` — results.

### Admin (authenticated + admin role)
- `/admin/hosts` — manage hosts.
- `/admin/hosts/create` — create host.

### Presentation display
- `/display/:pin` — read-only presentation screen, protected by a scoped display token or session.

Do not rely on route visibility for security; backend authorization is mandatory.

## 4. Host screens

### Dashboard
- Summary of quiz count and recent games.
- Button to create a quiz.
- Recent game history.

### Quiz list
- Quiz title, status, question count and last updated.
- Create, edit, preview and delete actions.

### Quiz editor
- Title and description.
- Add/reorder questions.
- Select question type.
- Enter question text.
- Set timer and points.
- Multiple choice: 2–4 options and one correct answer.
- True/False: fixed True/False options and choose correct answer.
- Save draft / publish.

### Game control
- Game PIN and copy/share affordance.
- Participant count and player list.
- Open presentation display.
- Start game / start question / next question / end game.
- Current question status and answer counts.
- Clear indication when a question is accepting answers or closed.

## 5. Participant screens

### Join
- PIN input.
- Nickname input.
- Clear validation errors: invalid PIN, game unavailable, game full, nickname already used.

### Waiting room
- Game PIN and nickname.
- Waiting for host message.
- Reconnection state.

### Answer screen
- Show question and answer buttons.
- Disable buttons after one answer is accepted.
- Show a submitted/waiting state.
- Do not reveal correctness until the server broadcasts question closure.
- If timer expires, show that the question is closed.

### Result screen
- Correct/incorrect feedback after reveal.
- Points awarded.
- Current total score and leaderboard if the host reveals it.

## 6. Presentation screen

- Optimized for laptop/projector and large screens.
- Full-screen layout with large text.
- Waiting room shows PIN and participant count.
- Active question shows question, options and synchronized countdown.
- Closed question shows correct answer and response distribution.
- Leaderboard shows top players.
- Final screen shows final ranking.
- No buttons that control the game.
- Never receive the correct answer before the reveal stage.

## 7. State management

Do not put every value in a global state store by default. Keep local component state for forms and use shared game/session state only where needed.

WebSocket events are authoritative notifications, but the client should recover by requesting a fresh safe game-state snapshot after reconnecting.

Use a server deadline (`question_ends_at`) for countdown display. A browser timer is only a visual approximation.

## 8. UX and accessibility

- Mobile-first participant screens.
- Large touch targets.
- High contrast between answer choices.
- Keyboard-accessible host controls.
- Clear loading, error, reconnecting and submitted states.
- Avoid relying only on colour to communicate correctness.
- Prevent accidental double-clicks on host controls.
- Show a clear confirmation before ending a live game.
