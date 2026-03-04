FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    postgresql-dev libzip-dev oniguruma-dev libpng-dev \
    icu-dev libxml2-dev curl-dev supervisor

RUN docker-php-ext-install \
    pdo pdo_pgsql pgsql zip mbstring gd intl xml bcmath pcntl opcache

RUN pecl install redis && docker-php-ext-enable redis

COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
