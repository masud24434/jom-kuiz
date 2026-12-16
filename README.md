# Private Quiz Platform — Technical Blueprint v1.0

This repository contains the implementation specification and local application foundation for a private, Kahoot-style live quiz application.

## Confirmed requirements

- Online web application hosted on a VPS.
- Multiple registered host accounts.
- Hosts are created/invited by an administrator; no public host registration.
- Participants join without creating accounts.
- Maximum 100 participants in one game.
- Host laptop controls the game and displays questions; participants answer on their phones.
- Question types in v1: multiple choice and True/False.
- Laravel + PHP backend, React + Vite frontend, MySQL database.
- Laravel Reverb for WebSockets; Redis for cache, queues and temporary game state.
- Private-use application, not a public quiz marketplace.

## Explicit implementation assumptions

These defaults are chosen so development can proceed without blocking. Confirm or change them before implementing the related module:

1. **Concurrent games:** support multiple game sessions at the same time, subject to VPS capacity and load testing.
2. **Quiz visibility:** quizzes are private to their owner. Administrators can manage host accounts and troubleshoot, but quiz sharing is not part of v1.
3. **Game capacity:** 100 players per session by default; the administrator may configure a lower limit. Do not expose an unlimited option.
4. **Question rules:** one correct answer for multiple choice; True/False has exactly two options.
5. **Scoring:** correct answers receive points based on speed; incorrect/no answer receives zero. Use the formula in `05-game-and-websocket-flow.md`.
6. **Presentation:** host controls and presentation display are separate browser views. The presentation display is read-only.
7. **Single repository:** keep Laravel and React in one Laravel repository, with React/Vite assets under `resources/js`. This simplifies deployment and same-origin authentication.

## Recommended stack

- PHP 8.3+ (use the version supported by the selected Laravel release)
- Current stable Laravel release compatible with the PHP version
- MySQL 8+
- Redis
- Laravel Sanctum for host SPA authentication
- Laravel Reverb + Laravel Echo for real-time events
- React + Vite
- Nginx + PHP-FPM
- Ubuntu LTS VPS

Pin exact framework/package versions when creating the project. Do not blindly use version numbers from old tutorials.

## Documents

1. `01-product-requirements.md` — scope, roles and acceptance criteria
2. `02-database-schema.md` — tables, fields, indexes and relationships
3. `03-backend-architecture-and-api.md` — Laravel structure, authorization and API contract
4. `04-frontend-architecture.md` — routes, pages and components
5. `05-game-and-websocket-flow.md` — game state machine, event contracts and scoring
6. `06-deployment-and-operations.md` — VPS, services, security and backups
7. `07-development-and-testing-plan.md` — build order and test plan

## How to use this with VS Code / an AI coding assistant

1. Extract the ZIP into a project workspace.
2. Open the extracted folder in VS Code.
3. Read this README and `01-product-requirements.md` first.
4. Ask the coding assistant to implement **one milestone at a time** from `07-development-and-testing-plan.md`.
5. Before accepting generated code, check it against the database, API and event contracts in these documents.
6. Run migrations and tests after each milestone. Do not ask the assistant to generate the whole application in one prompt.
7. Update the documents when you intentionally change a design decision.

Suggested first prompt:

> Read the documentation in this workspace. Do not generate the entire application. First review the requirements and architecture, identify any contradictions or missing decisions, and propose the exact commands to create the Laravel project with React/Vite in the same repository. Wait for my approval before changing files.

## Important

The Laravel 13 and React/Vite foundation is now scaffolded for local development. Quiz features, Sanctum authentication, and Reverb events remain to be implemented in milestones. The production server is not configured here. Validate package installation details against current official documentation as each related milestone begins.
