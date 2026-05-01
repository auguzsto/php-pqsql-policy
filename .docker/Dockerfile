FROM php:8.3-apache

ENV TZ=America/Sao_Paulo

# Install deps.
RUN apt-get update && apt-get install -y \
    zlib1g-dev \
    libzip-dev \
    unzip \
    ssl-cert

# Install ext php
RUN docker-php-ext-install zip
RUN apt-get install -y libpq-dev \
    && docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pdo pdo_pgsql pgsql

# Composer
COPY --from=composer /usr/bin/composer /usr/bin/composer

# App
WORKDIR /var/www/html

# Init
ENTRYPOINT [ "apache2-foreground" ]