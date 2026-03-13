#!/bin/sh
set -e

echo "🚀 Starting Laravel container..."

cd /var/www/html

# Fix permissions
echo "Fixing permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Generate APP_KEY jika belum ada
if [ -z "$APP_KEY" ]; then
    echo "Generating APP_KEY..."
    export APP_KEY=$(php artisan key:generate --show)
fi

# Clear cache
echo "Clearing caches..."
php artisan optimize:clear || true

# Storage link
echo "Creating storage link..."
php artisan storage:link || true

# Wait database
if [ ! -z "$DB_HOST" ]; then
    echo "Waiting for database..."

    until php -r "
        try {
            new PDO(
                'pgsql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
                getenv('DB_USERNAME'),
                getenv('DB_PASSWORD')
            );
            exit(0);
        } catch (Exception \$e) {
            exit(1);
        }
    "; do
        echo "Database not ready... waiting"
        sleep 2
    done

    echo "Database connected"
fi

# Run migrations
php artisan migrate --force || true

# Cache for production
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "✅ Container ready"

exec "$@"