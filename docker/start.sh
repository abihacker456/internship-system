#!/bin/sh
set -e

# Wait for MySQL to be ready (if using Fly MySQL)
if [ -n "$MYSQL_HOST" ]; then
    echo "Waiting for MySQL at $MYSQL_HOST..."
    until mysqladmin ping -h"$MYSQL_HOST" -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" --silent; do
        sleep 2
    done
    echo "MySQL is ready!"
fi

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Seed database if empty (only on first deploy)
if [ "$SEED_ON_DEPLOY" = "true" ]; then
    echo "Seeding database..."
    php artisan db:seed --force
fi

# Create storage link if needed
php artisan storage:link 2>/dev/null || true

# Start PHP-FPM in background
php-fpm8.2 -D

# Start Nginx in foreground
exec nginx -g "daemon off;"