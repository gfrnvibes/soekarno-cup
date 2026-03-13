# ===============================
# Stage 1 - PHP Dependencies
# ===============================
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --optimize-autoloader

COPY . .

# ===============================
# Stage 2 - Build Vite Assets
# ===============================
FROM node:20-alpine AS assets

WORKDIR /app

COPY package*.json ./
RUN npm ci

# copy project + vendor
COPY . .
COPY --from=vendor /app/vendor /app/vendor

RUN npm run build


# ===============================
# Stage 3 - Production
# ===============================
FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip nginx \
    libonig-dev libxml2-dev libzip-dev libicu-dev \
    libpng-dev libjpeg-dev libfreetype6-dev \
    libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure intl \
    && docker-php-ext-install \
        pdo pdo_mysql pdo_pgsql \
        mbstring xml intl zip gd opcache exif

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# copy project
COPY . .

# copy vendor
COPY --from=vendor /app/vendor /var/www/html/vendor

# copy assets
COPY --from=assets /app/public/build /var/www/html/public/build

RUN mkdir -p storage/framework/{cache,sessions,views} \
 && mkdir -p storage/app/public \
 && mkdir -p bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY docker/docker-entrypoint.sh /usr/local/bin/

RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["sh","-c","php-fpm -D && nginx -g 'daemon off;'"]