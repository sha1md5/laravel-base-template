# Base API

Base Laravel 13 setup featuring basic user management, localization, and an
admin dashboard alongside a versioned JSON API. Built to demonstrate a
production-like Laravel layout: API resources, form requests, services,
GDPR-aligned encryption of user identifiers at rest, queues, and a fully
scripted Docker dev environment.

## What's inside

| Surface         | Path                  | Auth                   |
| --------------- | --------------------- | ---------------------- |
| Admin sign-in   | `/admin/login`        | session                |
| Admin dashboard | `/admin/dashboard`    | session + `admin` role |
| API v1          | `/api/v1/*`           | Sanctum token          |
| Health probe    | `/api/health`         | Sanctum + `admin` role |

### Admin tools (role-gated)

| Tool      | URL                       | Purpose                                      |
| --------- | ------------------------- | -------------------------------------------- |
| Horizon   | `/admin/horizon`          | Redis queue dashboard + Horizon supervisor   |
| Telescope | `/admin/telescope`        | Request / query / job / mail introspection   |
| Scribe    | `/admin/api-specs`        | Generated API documentation with try-it-out  |
| Mailpit   | `http://localhost:8025`   | Outbound mail catcher (dev only)             |

## Key packages

| Package                     | Why it's here                                                                 |
| --------------------------- | ----------------------------------------------------------------------------- |
| `laravel/sanctum`           | Bearer-token API auth + first-party session auth for the admin surface       |
| `spatie/laravel-permission` | Role/permission tables + `role:` middleware for the admin gate               |
| `spatie/laravel-ciphersweet`| Application-layer encryption for user identifiers (`users.name`, `users.email`) with blind-index lookup — supports GDPR data-protection requirements |
| `spatie/laravel-activitylog`| Mainly used to track model changes across updates                            |
| `laravel/horizon`           | Redis queue manager                                                          |
| `laravel/telescope`         | Used for debug and inspection                                                |
| `knuckleswtf/scribe`        | Auto-generated API docs driven by routes + custom Scribe strategies          |
| `laravel/pint`              | Code style enforced via pre-push hook                                        |
| `larastan/larastan`         | Static analysis at level 8 (max) enforced via pre-push hook                  |
| `pestphp/pest`              | Feature test suite (sqlite `:memory:`, RefreshDatabase)                      |

## Dev runtime app setup

Docker-only. The entrypoint handles `.env`, composer/npm install, key generation, migrate, seed, asset publishing, and Scribe regen on boot.

```bash
export DOCKER_USER_ID=$(id -u) DOCKER_GROUP_ID=$(id -g)   # optional, matches host file ownership
docker compose -f docker-compose.dev.yml up -d --build
docker compose -f docker-compose.dev.yml logs -f php-base-api
```

App: `http://localhost:8000`. Initial admin/manager/user accounts are seeded on first boot — their passwords print to the entrypoint log (shown once).

➡️ **Full reference: [docs/DOCKER-DEV.md](docs/DOCKER-DEV.md)** — every
artisan / composer / npm command you'll use, queue ops, troubleshooting,
clean re-bootstrap, and shell aliases.

## Code style + tests

A pre-push git hook (`.githooks/pre-push`, wired automatically by
`composer install`) runs `pint --test`, `phpstan analyse`, and
`php artisan test --compact` inside the container and blocks the push on
failure. To run them yourself:

```bash
docker compose -f docker-compose.dev.yml exec -T -u www-data php-base-api vendor/bin/pint --dirty
docker compose -f docker-compose.dev.yml exec -T -u www-data php-base-api vendor/bin/phpstan analyse
docker compose -f docker-compose.dev.yml exec -T -u www-data php-base-api php artisan test --compact
```

## Localization

The app ships with English, Portuguese, and Russian translations. The locale
picker on the admin login + dashboard persists the choice to a cookie (and to
`users.locale` for authenticated users). API clients can also send `PATCH
/api/v1/user/locale` to set their preference. Resolution order per request:
`?locale=` query → user preference → cookie → `Accept-Language`.

