FROM php:8.2-fpm

# Установим зависимости
RUN apt-get update && apt-get install -y \
    git curl libpq-dev unzip zip && \
    docker-php-ext-install pdo pdo_pgsql

# Установим Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
