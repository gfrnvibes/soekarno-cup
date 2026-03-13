FROM php:8.3-fpm

# 1. Tambahkan dependency untuk image optimizer (jpegoptim, optipng, dll)
RUN apt-get update && apt-get install -y \
    git curl zip unzip nginx nodejs npm \
    libonig-dev libxml2-dev libzip-dev libicu-dev \
    libpng-dev libjpeg-dev libfreetype6-dev \
    libpq-dev \
    jpegoptim optipng pngquant gifsicle \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring xml intl zip gd opcache exif

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
RUN git config --global --add safe.directory /var/www/html

RUN composer install --no-dev --optimize-autoloader

RUN npm install
RUN npm run build

RUN chown -R www-data:www-data storage bootstrap/cache public
RUN chmod -R 775 storage bootstrap/cache

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

EXPOSE 8000

# 2. Tambahkan php artisan storage:link di sini
CMD sh -c "php artisan optimize:clear && \
    rm -rf public/storage && \
    php artisan storage:link && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache && \
    php artisan filament:upgrade --ansi && \
    php artisan filament:optimize --ansi && \
    php artisan migrate --force && \
    php-fpm -D && \
    nginx -g 'daemon off;'"