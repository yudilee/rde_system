#!/bin/sh
set -e

# Copy env if it doesn't exist
if [ ! -f /var/www/html/.env ]; then
    echo "Creating .env file..."
    cp /var/www/html/.env.example /var/www/html/.env
fi

# Generate APP_KEY if empty or not set
if ! grep -q "^APP_KEY=base64:" /var/www/html/.env; then
    echo "Generating Application Key..."
    php artisan key:generate --force
fi

# Ensure storage directories exist and have proper permissions
mkdir -p /var/www/html/storage/framework/cache/data
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/storage/app/backups

# Ensure database exists
if [ ! -f /var/www/html/database/database.sqlite ]; then
    echo "Creating database.sqlite..."
    touch /var/www/html/database/database.sqlite
fi

# Adjust permissions dynamically
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

# Optimize Laravel (Cache configurations, routes, and views)
echo "Caching Laravel config, routes, and views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start supervisor to run nginx, php-fpm, and queue-worker
echo "Starting Supervisord (Nginx, PHP-FPM, Queue Worker)..."
exec supervisord -c /etc/supervisor/conf.d/supervisord.conf
