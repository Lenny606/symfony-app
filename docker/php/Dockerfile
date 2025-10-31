FROM php:8.3-fpm-alpine

# System deps
RUN apk add --no-cache \
    git bash curl libzip-dev icu-dev oniguruma-dev libpng-dev libjpeg-turbo-dev libxml2-dev \
    postgresql-dev rabbitmq-c-dev $PHPIZE_DEPS

# PHP extensions
RUN docker-php-ext-configure gd --with-jpeg
RUN docker-php-ext-install -j$(nproc) intl mbstring gd pdo pdo_pgsql opcache zip

# Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Configure PHP
COPY docker/php/conf.d/app.ini /usr/local/etc/php/conf.d/app.ini

# Install Symfony CLI (optional but handy)
RUN curl -fsSL https://github.com/symfony-cli/symfony-cli/releases/latest/download/symfony-cli_linux_amd64.tar.gz \
    | tar -xz -C /usr/local/bin && mv /usr/local/bin/symfony /usr/local/bin/symfony

# Prepare runtime dirs
RUN mkdir -p var && chown -R www-data:www-data var

USER www-data

CMD ["php-fpm", "-F"]
