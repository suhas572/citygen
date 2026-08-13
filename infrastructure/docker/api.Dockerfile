# syntax=docker/dockerfile:1

FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    curl git unzip libzip-dev libicu-dev \
    && docker-php-ext-install pdo_mysql zip intl \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY backend/api/composer.json backend/api/composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts

COPY backend/api/ .
COPY infrastructure/docker/api-entrypoint.sh /usr/local/bin/citygen-api-entrypoint

RUN composer dump-autoload --optimize \
    && chmod +x /usr/local/bin/citygen-api-entrypoint

EXPOSE 8080

ENTRYPOINT ["citygen-api-entrypoint"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]
