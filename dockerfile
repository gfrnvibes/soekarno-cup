# ===============================
# Stage 1 - Build Vite Assets
# ===============================
FROM node:20-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# ===============================
# Stage 2 - Production (PHP + Nginx)
# ===============================
FROM php:8.3-fpm

# 1. Install System Dependencies & PHP Extensions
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

# 2. Ambil Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 3. Copy file konfigurasi composer & jalankan install
# Kita jalankan ini SEBELUM copy seluruh file agar build lebih cepat (cache layer)
COPY composer.json composer.lock ./

# SEKARANG composer install tidak akan error karena PHP sudah punya intl, gd, exif
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --optimize-autoloader

# 4. Copy seluruh file project
COPY . .

# 5. Ambil assets dari stage sebelumnya
COPY --from=assets /app/public/build /var/www/html/public/build

# 6. Setup Permissions
RUN mkdir -p storage/framework/{cache,sessions,views} \
 && mkdir -p storage/app/public \
 && mkdir -p bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

# 7. Config Nginx & Entrypoint
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY docker/docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["sh","-c","php-fpm -D && nginx -g 'daemon off;'"]