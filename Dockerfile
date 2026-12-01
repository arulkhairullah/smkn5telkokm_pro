# syntax=docker/dockerfile:1

FROM php:7.4-fpm-alpine AS base

# Ekstensi yang dibutuhkan Laravel 7 + PhpSpreadsheet (Excel) + Paperclip (gambar).
RUN apk add --no-cache \
        libzip-dev \
        icu-dev \
        oniguruma-dev \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring exif pcntl bcmath gd zip intl \
    && apk del .build-deps

# Jalankan Composer 2.2 dengan PHP 7.4 (image composer resmi sekarang memakai PHP 8.x).
COPY --from=composer:2.2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY composer.json composer.lock ./
COPY database ./database
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .

# .env bawaan hanya placeholder; nilai nyata diisi lewat env_file (.env.docker)
RUN cp .env.docker.example .env \
    && rm -f bootstrap/cache/packages.php bootstrap/cache/services.php \
    && php artisan package:discover --ansi \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache public

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]

# Nginx: static files disalin dari stage aplikasi yang sama.
FROM nginx:1.25-alpine AS web
COPY --from=base /var/www/public /var/www/public
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
