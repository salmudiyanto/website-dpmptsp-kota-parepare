# Lingkungan pengembangan lokal: PHP 7.3 + Apache (sesuai rule.md)
FROM php:7.3-apache

ARG UID=1000

# Debian buster sudah EOL: pakai server arsip
RUN sed -i 's|deb.debian.org|archive.debian.org|g; s|security.debian.org|archive.debian.org|g; /buster-updates/d' /etc/apt/sources.list \
    && apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype6-dev libwebp-dev libzip-dev \
    && docker-php-ext-configure gd --with-freetype-dir=/usr --with-jpeg-dir=/usr --with-webp-dir=/usr \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd zip bcmath exif \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Apache berjalan sebagai user yang sama dengan pemilik file di host agar storage dan uploads bisa ditulis
RUN usermod -u ${UID} www-data && groupmod -g ${UID} www-data

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}/!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini
