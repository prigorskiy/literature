ARG PHP_VERSION=8.4
FROM php:${PHP_VERSION}-fpm

ARG WWWUSER=1000
ARG WWWGROUP=1000

# system deps
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libicu-dev \
    zlib1g-dev \
    g++ \
    libssl-dev \
    wget \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-install pdo pdo_pgsql zip exif pcntl bcmath gd intl opcache

# Install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create user
RUN groupadd -g ${WWWGROUP} www && \
    useradd -u ${WWWUSER} -ms /bin/bash -g www www

# Копируем конфигурацию PHP-FPM
COPY www.conf /usr/local/etc/php-fpm.d/www.conf

# Set working dir
WORKDIR /var/www/html

# Chown
RUN chown -R www:www /var/www/html && chmod -R 755 /var/www/html

# Expose php-fpm sock is default; we don't expose http port here
USER www

# default cmd
CMD ["php-fpm"]
