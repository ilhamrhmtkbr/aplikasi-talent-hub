FROM php:8.0-fpm

ARG PHP_ENV=development
RUN cp /usr/local/etc/php/php.ini-${PHP_ENV} /usr/local/etc/php/php.ini

# Install dependencies
RUN apt-get update && apt-get install -y \
    libjpeg-dev \
    libpng-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    default-mysql-client \
    zip \
    unzip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp && \
    docker-php-ext-install \
    gd \
    mysqli \
    pdo \
    pdo_mysql \
    zip \
    && pecl install redis \
    && docker-php-ext-enable redis

# Install Composer (untuk build production)
ARG PHP_ENV=development
RUN if [ "${PHP_ENV}" = "production" ] ; then \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer; \
    fi

# Set working directory
WORKDIR /var/www/html

# Command untuk development atau production
# Development: tidak ada flag optimize
# Production: optimize autoloader dan hapus dependency dev
ARG PHP_ENV=development
RUN if [ "$PHP_ENV" = "production" ] ; then \
    composer install --no-dev --optimize-autoloader; \
    fi