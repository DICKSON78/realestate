#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Point nginx at the Cloud Run runtime port
sed -i "s/listen 8080;/listen ${PORT};/" /etc/nginx/conf.d/default.conf

# Never serve Vite dev-server URLs in production (stale hot file from a local dev build)
rm -f /var/www/html/public/hot

cd /var/www/html

# Ensure storage + cache are writable by the PHP-FPM worker
chmod -R 777 storage bootstrap/cache public 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache public 2>/dev/null || true

# Bake env-driven config (env is injected by Cloud Run at container start)
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Idempotent storage symlink (public/storage -> storage/app/public)
php artisan storage:link || true

# Populate any missing DB photo references in the background (files are baked into the image)
su -s /bin/sh www-data -c 'php artisan rems:photos > /dev/null 2>&1' &

# Start PHP-FPM in the background and wait for it to accept connections
php-fpm &
php -r 'for ($i = 0; $i < 60; $i++) { $c = @stream_socket_client("tcp://127.0.0.1:9000", $e, $s, 1); if ($c) { fclose($c); exit(0); } usleep(200000); }' || true

# nginx as the foreground process (PID 1)
exec nginx -g 'daemon off;'
