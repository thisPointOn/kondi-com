# syntax=docker/dockerfile:1

# --- Stage 1: build front-end assets (Vite) ---
FROM node:20-slim AS assets
WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources
RUN npm ci && npm run build

# --- Stage 2: PHP runtime (FrankenPHP serves Laravel's public/) ---
FROM dunglas/frankenphp:1-php8.3
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN install-php-extensions pcntl zip intl

WORKDIR /app
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts \
 && php artisan package:discover --ansi

ENV APP_ENV=production \
    APP_DEBUG=false

EXPOSE 8080
CMD ["sh", "-c", "php artisan config:clear; exec frankenphp php-server --root public/ --listen :${PORT:-8080}"]
