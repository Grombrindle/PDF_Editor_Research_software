FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    zip \
    unzip \
    libzip-dev

# Install PHP extensions for 8.3
RUN docker-php-ext-configure intl \
    && docker-php-ext-install pdo_mysql intl mbstring exif pcntl bcmath gd zip

# COMPOSER INSTALLATION LOGIC
# 1. Try copying from official image first
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 2. Manual fallback if the copy failed or binary is missing
RUN if [ ! -f /usr/bin/composer ]; then \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer; \
    fi

# Install Node.js 20.x
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Fix permissions for the www-data user
RUN usermod -u 1000 www-data && groupmod -g 1000 www-data

WORKDIR /var/www/html

USER www-data