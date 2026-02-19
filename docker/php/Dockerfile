FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    vim \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    soap

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY php.ini /usr/local/etc/php/conf.d/custom.ini

RUN usermod -u 1000 www-data && \
    groupmod -g 1000 www-data

WORKDIR /var/www/html

RUN echo '#!/bin/bash\nphp /var/www/html/public/cli.php "$@"' > /usr/local/bin/cli-patterns && \
    chmod +x /usr/local/bin/cli-patterns

EXPOSE 9000

CMD ["php-fpm"]
