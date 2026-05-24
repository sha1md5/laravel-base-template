# Docker (dev)

## Services

| Service              | Image / build       | Host port      | Role                              |
| -------------------- | ------------------- | -------------- | --------------------------------- |
| `php-base-api`     | local (PHP 8.4)     | `8000`         | App + Horizon + scheduler + cron  |
| `mysql-base-api`   | `mysql:8.4`         | `3306`         | DB                                |
| `redis-base-api`   | `redis:7-alpine`    | `6379`         | Cache / session / queue           |
| `mailpit-base-api` | `axllent/mailpit`   | `1025`, `8025` | SMTP catcher + UI                 |

Endpoints: app `http://localhost:8000` · admin `/admin/login` · horizon `/admin/horizon` · telescope `/admin/telescope` · API docs `/admin/api-specs` · Mailpit UI `http://localhost:8025`.

## Prereqs

Docker 24+ with Compose v2. **Nothing else** — no host PHP/Node/Composer.

## First run

```bash
git clone <repo> base-api && cd base-api
export DOCKER_USER_ID=$(id -u) DOCKER_GROUP_ID=$(id -g)   # optional, matches file ownership
docker compose -f docker-compose.dev.yml up -d --build
docker compose -f docker-compose.dev.yml logs -f php-base-api
```

Image build ≈3–5 min. Container then runs `docker/entrypoint.sh` which, on first boot:

1. `.env` ← `.env.example.dev` (if missing)
2. `composer install` (if `vendor/` missing)
3. `composer clear-all`
4. `npm ci` + `npm run build` (if missing)
5. `APP_KEY` ← `php artisan key:generate` (if blank)
6. `CIPHERSWEET_KEY` ← `php artisan ciphersweet:generate-key` (if blank — never rotates a real key)
7. `php artisan storage:link`
8. `php artisan migrate --force && php artisan db:seed --force` (only if no migration recorded yet)
9. Publish Horizon / Telescope vendor assets
10. `php artisan scribe:generate` (every boot — always reflects current routes)
11. `exec supervisord` → `artisan serve` + `horizon` + `schedule:work` + `cron`

Subsequent boots skip everything that's already done.

## `.env`

Gitignored. Seeded from `.env.example.dev`. Edit on host (bind-mounted) then `dc restart php-base-api`. Notable keys:

| Key                                            | Default                         | Note                                              |
| ---------------------------------------------- | ------------------------------- | ------------------------------------------------- |
| `APP_URL`                                      | `http://localhost:8000`         | Mail links, Scribe try-it-out                     |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD`  | `php-base-api`                | Must match MySQL container env                    |
| `REDIS_PASSWORD`                               | `redis-secret`                  | Must match Redis container env                    |
| `MAIL_HOST` / `MAIL_PORT`                      | `mailpit-base-api` / `1025`   | Outbound SMTP → Mailpit                           |
| `APP_AVAILABLE_LOCALES`                        | `en,pt,ru`                      | Comma-separated short codes                       |

`check-env-vars.php` (runs post-`composer install`) warns about keys in the example but missing in `.env`.

## Aliases (recommended)

```bash
alias dc='docker compose -f docker-compose.dev.yml'
alias dca='dc exec -u www-data php-base-api'   # app as www-data (runtime user)
alias dcr='dc exec php-base-api'               # app as root (apt, chown, etc.)
alias dcm='dc exec mysql-base-api'             # mysql
```

Open a shell: `dca zsh` (or `dcr zsh` for root).

## Commands

### Manual bootstrap (entrypoint does these — listed for re-runs)

```bash
dca composer install
dca npm ci && dca npm run build
dca php artisan key:generate
dca php artisan ciphersweet:generate-key             # prints new key — copy into .env manually
dca php artisan storage:link
dca php artisan migrate --seed
dca php artisan vendor:publish --tag=horizon-assets
dca php artisan vendor:publish --tag=telescope-assets
dca php artisan scribe:generate
```

### Database

```bash
dca php artisan migrate                              # apply pending
dca php artisan migrate:status                       # what ran / pending
dca php artisan migrate:rollback --step=1
dca php artisan migrate:fresh --seed                 # nuke + re-migrate + re-seed
dca php artisan db:seed --class=UserSeeder
dcm mysql -uphp-base-api -pphp-base-api php-base-api
```

### Caches

`composer clear-all` is the dev-safe button. **Do not run `composer cache-all` locally** (freezes config/route lookups).

```bash
dca composer clear-all
dca php artisan optimize:clear
dca php artisan config:clear     # also: route:clear, view:clear, cache:clear
```

### Queues / scheduler

```bash
dca php artisan horizon:status
dca php artisan horizon:terminate                    # drain + supervisor restarts
dca php artisan queue:restart
dca php artisan queue:failed
dca php artisan queue:retry all
dca php artisan schedule:list
dca php artisan schedule:run
```

### Inspection / debug

```bash
dca php artisan route:list --except-vendor
dca php artisan route:list --path=api/v1
dca php artisan config:show app
dca php artisan about
dca php artisan tinker
dca php artisan pail --timeout=0
dc logs -f php-base-api
dca tail -f storage/logs/laravel.log
```

### Tests / style / static analysis

```bash
dca php artisan test --compact
dca php artisan test --compact --filter=AuthTest
dca php artisan test --parallel
dca vendor/bin/pint --dirty --format agent
dca vendor/bin/pint --test --format agent            # CI mode
dca vendor/bin/phpstan analyse                       # level 8
```

### Composer / npm

```bash
dca composer require <vendor>/<pkg>                  # add --dev for dev deps
dca composer outdated --direct
dca npm run dev                                      # Vite HMR (leave running)
dca npm run build
```

### Lifecycle

```bash
dc ps
dc restart php-base-api
dc stop                                              # keep volumes
dc down                                              # remove containers, keep volumes
dc down -v                                           # WIPE DB + Redis volumes
dc build --no-cache php-base-api                   # after Dockerfile / entrypoint edits
```

### Git hooks (pre-push)

`composer install` wires `core.hooksPath` to `.githooks/`. The included `pre-push` hook runs `pint --test`, `phpstan analyse`, and `php artisan test --compact` inside the container; failures block the push. To rerun manually:

```bash
.githooks/pre-push
```

To bypass (use sparingly): `git push --no-verify`.

### Full re-bootstrap

```bash
dc down -v
rm -rf vendor node_modules public/build .env
dc up -d --build
```

## Troubleshooting

| Symptom                                                | Fix                                                                                              |
| ------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `vendor/autoload.php: No such file…`                   | Entrypoint not done yet. Tail logs.                                                              |
| Horizon / Telescope unstyled                           | `dca php artisan vendor:publish --tag=horizon-assets` (or `telescope-assets`)                    |
| Permission denied writing `storage/`                   | Host UID mismatch. Export `DOCKER_USER_ID` / `DOCKER_GROUP_ID` then `up --build`.                |
| `SQLSTATE[HY000] [2002] Connection refused`            | MySQL not healthy yet. `dc ps` — wait.                                                           |
| `ViteException: Unable to locate file in Vite manifest`| `rm -rf public/build` then `dc restart` (entrypoint rebuilds) or `dca npm run build`.            |
| Front-end changes not reflected                        | `dca npm run dev` for HMR; otherwise rebuild.                                                    |
