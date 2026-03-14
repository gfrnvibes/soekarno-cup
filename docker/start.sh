#!/bin/bash
set -e

echo "Starting Laravel application..."

# Set proper permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Clear and optimize Laravel
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Create storage link if not exists
if [ ! -L "/var/www/html/public/storage" ]; then
    php artisan storage:link
fi

# Cache configuration for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize Filament
php artisan filament:optimize

# Check if database is accessible
echo "Waiting for database..."
until php artisan tinker --execute="DB::connection()->getPdo();" >/dev/null 2>&1; do
    echo "Database is not ready, waiting..."
    sleep 2
done

echo "Database is ready!"

# Run migrations if in production mode and SHOULD_MIGRATE is set
if [ "${SHOULD_MIGRATE}" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force
fi

# Start services with supervisor
echo "Starting services..."
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf