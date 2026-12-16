#!/bin/sh
set -eu
port=${PORT:-10000}
case "$port" in *[!0-9]*) exit 1 ;; esac
printf 'Listen %s\n' "$port" > /etc/apache2/ports.conf
sed -i "s|<VirtualHost \\*:[0-9]*>|<VirtualHost *:$port>|" /etc/apache2/sites-available/000-default.conf
export APP_URL="${RENDER_EXTERNAL_URL:-http://localhost:$port}"
export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
touch "$DB_DATABASE"
php artisan migrate --force --no-interaction
chown -R www-data:www-data database storage bootstrap/cache
exec apache2-foreground
