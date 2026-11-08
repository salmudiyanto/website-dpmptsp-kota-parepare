# PHP 7.4 sesuai target runtime (rule.md: kompatibel PHP 7.3+, dump SQL dibuat dengan PHP 7.4)
FROM php:7.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Composer 2 (kompatibel PHP 7.4)
COPY --from=composer:2.2 /usr/bin/composer /usr/bin/composer

# Document root Apache ke folder public/ dan izinkan .htaccess Laravel
RUN sed -i 's#/var/www/html#/var/www/html/public#g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf

# Batas upload (default PHP hanya 2 MB; menu Unduhan mengizinkan hingga 20 MB)
RUN printf 'upload_max_filesize=20M\npost_max_size=25M\n' > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html

# Install dependency lebih dulu agar layer ini di-cache
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
