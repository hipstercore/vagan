# Stage 1: install PHP dependencies
FROM composer:2 AS composer-build
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader
COPY . .
RUN composer dump-autoload --optimize --classmap-authoritative

# Stage 2: build frontend assets (needs vendor/tightenco/ziggy for resources/js/app.js)
FROM node:20-alpine AS node-build
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
COPY --from=composer-build /app/vendor ./vendor
RUN npm run build

# Stage 3: nginx with static files baked in (fresh assets on every rebuild)
FROM nginx:alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=composer-build /app/public /var/www/html/public
COPY --from=node-build /app/public/build /var/www/html/public/build

# Stage 4: runtime image
FROM php:8.3-fpm-alpine AS app

RUN apk add --no-cache \
        postgresql-dev \
        libzip-dev \
        libpng-dev \
        icu-dev \
        oniguruma-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring bcmath zip gd exif pcntl intl opcache

WORKDIR /var/www/html

COPY --from=composer-build /app /var/www/html
COPY --from=node-build /app/public/build /var/www/html/public/build

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

USER www-data

EXPOSE 9000
CMD ["php-fpm"]
