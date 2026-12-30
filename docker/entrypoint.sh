#!/bin/sh
set -e

# Without an explicit key, generate one and keep it in the data volume.
if [ -z "$APP_KEY" ]; then
    if [ ! -f /data/app.key ]; then
        (umask 077 && php artisan key:generate --show --no-ansi > /data/app.key)
    fi
    chown www-data:www-data /data/app.key
    APP_KEY="$(cat /data/app.key)"
    export APP_KEY
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    touch "$DB_DATABASE"
    chown www-data:www-data /data "$DB_DATABASE"
fi

php artisan package:discover --ansi
php artisan migrate --force

if [ "$SEED_DEMO_DATA" = "true" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec docker-php-entrypoint "$@"
