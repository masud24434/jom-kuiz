# 02 — Database Schema

This is a logical schema specification. Generate Laravel migrations from it; do not treat the examples as a ready-to-run SQL dump. Use InnoDB, foreign keys, appropriate indexes and UTC timestamps.

## 1. `users`

Host and administrator accounts.

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| name | VARCHAR(120) | required |
| email | VARCHAR(190) | unique, required |
| password | VARCHAR(255) | hashed |
| role | VARCHAR(20) | `admin` or `host` |
| status | VARCHAR(20) | `active` or `disabled` |
| email_verified_at | TIMESTAMP NULL | optional |
| remember_token | VARCHAR(100) NULL | Laravel |
| created_at / updated_at | TIMESTAMP | required |

Use Laravel's standard password hashing. Do not store plaintext passwords.

## 2. `quizzes`

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| user_id | BIGINT UNSIGNED | FK users.id |
| title | VARCHAR(180) | required |
| description | TEXT NULL | optional |
| status | VARCHAR(20) | `draft` or `published` |
| deleted_at | TIMESTAMP NULL | soft delete recommended |
| created_at / updated_at | TIMESTAMP | required |

Indexes: `(user_id, status)`. A quiz is private to its owner in v1.

## 3. `questions`

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| quiz_id | BIGINT UNSIGNED | FK quizzes.id |
| question_text | TEXT | required |
| question_type | VARCHAR(30) | `multiple_choice` or `true_false` |
| time_limit_seconds | SMALLINT UNSIGNED | validated range, e.g. 5–120 |
| points | SMALLINT UNSIGNED | default 1000 |
| sort_order | INT UNSIGNED | required |
| created_at / updated_at | TIMESTAMP | required |

Indexes: `(quiz_id, sort_order)`.

## 4. `question_options`

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| question_id | BIGINT UNSIGNED | FK questions.id |
| option_text | VARCHAR(500) | required |
| sort_order | TINYINT UNSIGNED | required |
| is_correct | BOOLEAN | default false |
| created_at / updated_at | TIMESTAMP | required |

Rules:
- Multiple choice: 2–4 options and exactly one correct option.
- True/False: exactly two options, with one correct option. The UI may present fixed True and False labels.
- Never include `is_correct` in participant-facing question API responses before the question closes.

Index: `(question_id, sort_order)`.
Consider enforcing correctness rules in application validation and tests; cross-row constraints may not be portable.

## 5. `game_sessions`

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| quiz_id | BIGINT UNSIGNED | FK quizzes.id |
| host_id | BIGINT UNSIGNED | FK users.id |
| game_pin | CHAR(6) | indexed; unique among active games |
| status | VARCHAR(20) | `waiting`, `playing`, `finished`, `cancelled` |
| max_players | SMALLINT UNSIGNED | default 100; max 100 |
| current_question_id | BIGINT UNSIGNED NULL | FK questions.id, nullable |
| question_started_at | DATETIME NULL | UTC |
| question_ends_at | DATETIME NULL | UTC |
| started_at | DATETIME NULL | UTC |
| ended_at | DATETIME NULL | UTC |
| created_at / updated_at | TIMESTAMP | required |

Indexes:
- `(host_id, created_at)`
- `(status, game_pin)`
- `(quiz_id, created_at)`

PIN generation must check collisions against active sessions. A plain unique index on all historical PINs would prevent reuse forever; either retain unique PINs forever or implement a carefully tested active-PIN reservation strategy. For MVP simplicity, use a random PIN and check active sessions inside a transaction with retry.

## 6. `game_players`

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| game_session_id | BIGINT UNSIGNED | FK game_sessions.id |
| nickname | VARCHAR(40) | required |
| nickname_normalized | VARCHAR(40) | case-folded value |
| reconnect_token_hash | VARCHAR(255) | hash only; never store raw token |
| total_score | INT UNSIGNED | default 0 |
| total_correct | SMALLINT UNSIGNED | default 0 |
| connection_status | VARCHAR(20) | `connected` or `disconnected` |
| last_seen_at | DATETIME NULL | UTC |
| joined_at | DATETIME | UTC |
| created_at / updated_at | TIMESTAMP | required |

Unique index: `(game_session_id, nickname_normalized)`.
Index: `(game_session_id, total_score)`.
The raw reconnect token is returned once to the participant and stored securely by the browser; only its hash is stored in the database.

## 7. `player_answers`

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| game_session_id | BIGINT UNSIGNED | FK game_sessions.id |
| game_player_id | BIGINT UNSIGNED | FK game_players.id |
| question_id | BIGINT UNSIGNED | FK questions.id |
| selected_option_id | BIGINT UNSIGNED | FK question_options.id |
| is_correct | BOOLEAN | server-calculated |
| response_time_ms | INT UNSIGNED NULL | server-calculated |
| points_awarded | INT UNSIGNED | server-calculated |
| submitted_at | DATETIME | server timestamp |
| created_at / updated_at | TIMESTAMP | required |

Critical unique index: `(game_player_id, question_id)` to prevent duplicate answers.
Indexes: `(game_session_id, question_id)` and `(game_player_id, submitted_at)`.

## 8. Optional `game_events` audit table

Add only if useful during implementation.

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| game_session_id | BIGINT UNSIGNED | FK |
| actor_type | VARCHAR(20) | `host`, `system` |
| actor_id | BIGINT UNSIGNED NULL | nullable |
| event_type | VARCHAR(60) | e.g. `game_started` |
| metadata | JSON NULL | non-sensitive details |
| created_at | TIMESTAMP | required |

Do not log reconnect tokens, passwords or sensitive participant data.

## 9. Relationships

- User has many quizzes.
- User has many game sessions as host.
- Quiz belongs to user.
- Quiz has many questions.
- Question has many options.
- Quiz has many game sessions.
- Game session belongs to quiz and host.
- Game session has many players.
- Game player belongs to a game session.
- Game player has many answers.
- Question has many player answers.
- Selected option belongs to a question.

## 10. Data integrity and deletion

- Use foreign keys.
- Prefer restricting deletion of quizzes/questions that have historical game results.
- Soft-delete quizzes rather than cascading away historical results.
- Never cascade-delete game answers merely because a host account is disabled.
- Use database transactions when joining players, accepting answers, advancing questions and ending games.
- Store timestamps in UTC; convert to local time in the UI.
