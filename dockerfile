# =============================================================================
# Stage 1: Composer dependencies
# =============================================================================
FROM composer:2 AS composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --prefer-dist \
    --no-interaction \
    --no-scripts 
    
# =============================================================================
# Stage 2: Node.js frontend build (Vite / Mix / dll)
# =============================================================================
FROM node:20-alpine AS node-builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
COPY --from=composer /app/vendor ./vendor
RUN npm run build

# =============================================================================
# Stage 3: Final production image (PHP + Nginx + Supervisor)
# =============================================================================
FROM php:8.3-fpm-alpine

# Install sistem dependencies minimal + supervisord
RUN apk add --no-cache \
    nginx \
    supervisor \
    ca-certificates \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    libxml2-dev \
    oniguruma-dev \
    postgresql-dev \
    jpegoptim optipng pngquant gifsicle \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        pdo_pgsql \
        mbstring \
        xml \
        intl \
        zip \
        gd \
        opcache \
        exif \
    && rm -rf /var/cache/apk/*

# Install Composer dari stage sebelumnya
COPY --from=composer /usr/bin/composer /usr/bin/composer

# Copy aplikasi & dependensi Composer
WORKDIR /var/www/html
COPY --from=composer /app/vendor ./vendor
COPY --from=node-builder /app/public/build ./public/build
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1
RUN git config --global --add safe.directory /var/www/html

RUN composer install --no-dev --optimize-autoloader

# Copy konfigurasi
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Buat folder storage & set permission (hanya sekali di sini)
RUN mkdir -p storage/logs \
    storage/framework/{cache,sessions,views} \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache public \
    && chmod -R 775 storage bootstrap/cache \
    && php artisan optimize:clear \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && php artisan storage:link --force || true

# Healthcheck (penting untuk orchestrator)
HEALTHCHECK --interval=30s --timeout=3s --start-period=30s --retries=3 \
    CMD wget --quiet --tries=1 --spider http://localhost:80 || exit 1

# Jalankan sebagai non-root
USER www-data

EXPOSE 80

# Supervisor sebagai entrypoint utama
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]