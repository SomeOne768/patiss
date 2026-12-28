FROM php:8.4-fpm

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Core dependencies
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
# fileinfo is enabled by default in official php images
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        intl \
        pdo \
        pdo_mysql \
        zip \
        opcache \
        gd \
    && pecl install redis xdebug \
    && docker-php-ext-enable redis xdebug
    # xdebug is disabled by default, enable it per-command with XDEBUG_MODE=debug|coverage

WORKDIR /var/www/html
