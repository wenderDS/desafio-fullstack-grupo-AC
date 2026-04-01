#!/bin/sh
set -e

# Bind mount do host: garantir que o FPM (www-data) possa escrever caches e views.
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true
fi

exec docker-php-entrypoint "$@"
