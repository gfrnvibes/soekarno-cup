FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip nginx nodejs npm \
    libonig-dev libxml2-dev libzip-dev libicu-dev \
    libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql mbstring xml intl zip gd opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# install php dependency
RUN composer install --no-dev --optimize-autoloader

# install node dependency
RUN npm install

# build vite assets
RUN npm run build

RUN chown -R www-data:www-data storage bootstrap/cache

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

EXPOSE 8000

CMD sh -c "php artisan optimize:clear && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache && \
    php artisan filament:optimize && \
    php artisan migrate --force && \
    php-fpm -D && \
    nginx -g 'daemon off;'"