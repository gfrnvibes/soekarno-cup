#!/sh
set -e

echo "🚀 Starting Laravel container..."

# Pastikan folder log ada agar tidak Error 500
mkdir -p /var/www/html/storage/logs
touch /var/www/html/storage/logs/laravel.log

# Fix permissions
echo "Fixing permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Clear cache & Link storage
echo "Optimizing..."
php artisan optimize:clear || true
php artisan storage:link --force || true # Gunakan --force agar tidak error jika link sudah ada

# Run migrations (pastikan DB_HOST sudah ada di environment variable)
if [ ! -z "$DB_HOST" ]; then
    echo "Running migrations..."
    php artisan migrate --force || echo "Migration failed, but continuing..."
fi

# Cache for production
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "✅ Container ready"
exec "$@"