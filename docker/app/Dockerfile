FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip libsqlite3-dev libzip-dev libpng-dev \
    && docker-php-ext-install pdo pdo_sqlite zip gd bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
