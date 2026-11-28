FROM php:8.3-apache

# Extensions PHP : PDO MySQL (cours PHP objet), Intl pour les dates en français
RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev \
    && docker-php-ext-install pdo_mysql intl \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Seul le dossier public/ est exposé au navigateur
COPY docker/php/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/php.ini /usr/local/etc/php/conf.d/bivouak.ini

WORKDIR /var/www/html
