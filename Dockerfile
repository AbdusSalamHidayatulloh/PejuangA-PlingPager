# ---------- Stage 1: install PHP dependencies (Composer) ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts --ignore-platform-reqs

# ---------- Stage 2: build frontend assets (Vite) ----------
FROM node:20-alpine AS assets
WORKDIR /app
COPY --from=vendor /app /app
RUN npm ci
RUN npm run build

# ---------- Stage 3: final image that Render runs ----------
FROM php:8.3-apache

# PHP extensions: Postgres, zip, bcmath (SQLite is already built in)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libzip-dev unzip \
    && docker-php-ext-install pdo_pgsql zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# Apache: enable URL rewriting and serve from Laravel's /public folder
RUN a2enmod rewrite
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Copy app + vendor, then the built frontend assets
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build

# Laravel needs to write to these folders
RUN chown -R www-data:www-data storage bootstrap/cache

# On start: use Render's PORT, discover packages, cache config, migrate, run Apache
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT:-10000}/\" /etc/apache2/sites-available/000-default.conf && php artisan package:discover --ansi && php artisan config:cache && php artisan migrate --force && apache2-foreground"]
