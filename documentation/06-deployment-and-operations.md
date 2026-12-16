# 06 — Deployment and Operations

## 1. Initial production topology

Start with one VPS to control cost and operational complexity.

- Ubuntu LTS
- Nginx
- PHP-FPM
- Laravel application
- MySQL
- Redis
- Laravel Reverb process
- Laravel queue worker
- Scheduler/cron
- HTTPS certificate

A starting VPS target is 4 vCPU, 8 GB RAM and 80 GB SSD. This is a starting point, not a guarantee of capacity. Benchmark the actual application and provider.

Choose a Singapore or nearby region with reliable latency to Malaysian users. Compare provider network quality, backup options and support before purchasing.

## 2. Domain and routing

Example:
- `quiz.example.com` — application and API.
- WebSocket endpoint may use `quiz.example.com` over secure WebSockets, proxied by Nginx.

Prefer same-origin frontend/API for simpler Sanctum cookie authentication.

Nginx must proxy WebSocket upgrade headers to the Reverb process. Configure TLS for both HTTP and WebSocket traffic.

## 3. Environment configuration

Use environment variables for:
- APP_ENV, APP_DEBUG=false, APP_URL
- database connection
- Redis connection
- cache and queue drivers
- session settings
- Sanctum stateful domains
- Reverb app credentials and host/port
- mail settings if password reset email is enabled

Never commit `.env`, production credentials, private keys or Reverb secrets to source control. Commit `.env.example` with placeholders only.

## 4. Process supervision

Use systemd or Supervisor to keep these processes running:
- PHP-FPM
- Reverb server
- queue worker(s)
- scheduler via cron (`schedule:run` every minute)

Configure automatic restart and log rotation. Test that services restart after VPS reboot.

## 5. Security checklist

- HTTPS only.
- APP_DEBUG disabled in production.
- Strong administrator passwords and secure password reset.
- Rate-limit login, PIN join, reconnect and answer endpoints.
- Validate and authorize every host operation.
- Scope host data by owner.
- Validate WebSocket channel authorization.
- Do not expose correct answers before reveal.
- Do not trust client score, player ID or timestamps.
- Store password hashes and participant reconnect-token hashes only.
- Restrict database and Redis ports to localhost/private network.
- Firewall only required ports (normally SSH, HTTP and HTTPS).
- Use SSH keys and disable password SSH login where practical.
- Keep OS and dependencies patched.
- Back up database and test restoration.

## 6. Backups

- Daily MySQL backup to storage separate from the VPS.
- Retain a sensible rotation, e.g. 7 daily and 4 weekly backups.
- Back up uploaded media if/when image questions are introduced.
- Do not store backups only on the same VPS.
- Test restoring a backup before relying on it.

## 7. Monitoring

Monitor:
- CPU and RAM
- disk usage
- MySQL connections and slow queries
- Redis memory
- Reverb connections
- queue backlog
- HTTP error rates
- WebSocket disconnects
- active game/player counts

Keep application logs useful but do not log passwords, tokens or sensitive data.

## 8. Deployment sequence

1. Provision VPS and configure SSH/firewall.
2. Install supported PHP version/extensions, Composer, Node.js, MySQL, Redis and Nginx.
3. Deploy repository.
4. Configure `.env`.
5. Install Composer and npm dependencies.
6. Build frontend assets.
7. Run migrations.
8. Create first administrator securely (seeder or one-time command; never a public default password).
9. Configure Nginx and HTTPS.
10. Configure Reverb reverse proxy and TLS.
11. Configure queue worker and scheduler.
12. Verify logs, backups and service restarts.
13. Run smoke tests.
14. Run load tests before a real event.

## 9. Capacity disclaimer

The 100-player target must be verified through load testing on the chosen VPS. Measure a realistic pattern: simultaneous joins, question broadcast, 100 answer submissions in a short interval, leaderboard generation and WebSocket delivery. Do not advertise a larger concurrent capacity until tested.
