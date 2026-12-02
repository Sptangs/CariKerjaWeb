#!/bin/sh
set -e

cd /var/www/html

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

php artisan config:clear >/dev/null 2>&1 || true

php artisan package:discover --ansi || true

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

exec "$@"
