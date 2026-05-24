#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

as_app() { gosu www-data "$@"; }

if [ ! -f .env ]; then
    cp .env.example.dev .env
    chown www-data:www-data .env
fi

if [ ! -f vendor/autoload.php ]; then
    as_app composer install --no-interaction --prefer-dist --optimize-autoloader
fi

as_app composer clear-all

if [ -f package.json ] && [ ! -d node_modules ]; then
    as_app bash -lc 'npm ci --no-audit --no-fund || npm install --no-audit --no-fund'
fi

if [ -f package.json ] && [ ! -d public/build ]; then
    as_app bash -lc 'npm run build'
fi

if ! grep -qE '^APP_KEY=base64:' .env; then
    as_app php artisan key:generate --force --no-interaction
fi

if grep -qE '^CIPHERSWEET_KEY=$' .env; then
    NEW_CS_KEY="$(as_app php artisan ciphersweet:generate-key --no-interaction 2>&1 \
        | grep -oE '[a-f0-9]{64}' | tail -n1)"
    as_app sed -i "s|^CIPHERSWEET_KEY=.*|CIPHERSWEET_KEY=${NEW_CS_KEY}|" .env
fi

if [ ! -L public/storage ]; then
    as_app php artisan storage:link --quiet || true
fi

if ! as_app php artisan migrate:status 2>/dev/null | grep -qE '\bRan\b'; then
    if as_app php artisan migrate --force --no-interaction; then
        as_app php artisan db:seed --force --no-interaction || true
    fi
fi

[ -d public/vendor/horizon ]                  || as_app php artisan vendor:publish --tag=horizon-assets   --force --no-interaction --quiet || true
[ -d public/vendor/telescope ]                || as_app php artisan vendor:publish --tag=telescope-assets --force --no-interaction --quiet || true
as_app php artisan scribe:generate --no-interaction || true

exec "$@"
