FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libbz2-dev \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libpq-dev \
        libwebp-dev \
        libxml2-dev \
        libxslt1-dev \
        libzip-dev \
        postgresql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        bz2 \
        calendar \
        curl \
        exif \
        ftp \
        gd \
        gettext \
        intl \
        mbstring \
        mysqli \
        pdo_mysql \
        pdo_pgsql \
        pgsql \
        shmop \
        sockets \
        sysvmsg \
        sysvsem \
        sysvshm \
        xsl \
        zip \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

COPY docker/apache.conf /etc/apache2/conf-available/uptd-kemenkes.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/uptd-kemenkes.ini

RUN a2enconf uptd-kemenkes

WORKDIR /var/www/html
COPY . .
COPY docker/config.php application/config/development/config.php
COPY docker/database.php application/config/development/database.php
COPY docker/config.php application/config/testing/config.php
COPY docker/database.php application/config/testing/database.php
COPY docker/config.php application/config/production/config.php
COPY docker/database.php application/config/production/database.php

RUN mkdir -p \
        application/logs \
        assets/tmp \
        logs \
        tmp \
        tmp_mount/signed \
        tmp_mount/unsigned \
        tmp_mount/tmp \
        uploads \
    && chown -R www-data:www-data \
        application/logs \
        assets/tmp \
        logs \
        tmp \
        tmp_mount \
        uploads

EXPOSE 80

CMD ["apache2-foreground"]
