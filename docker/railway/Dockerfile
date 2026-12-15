# Image de production pour Railway : contrairement à docker/php/Dockerfile (développement),
# le code est copié DANS l'image et les dépendances sont installées sans les outils de dev.
# Railway la construit avec la variable RAILWAY_DOCKERFILE_PATH=docker/railway/Dockerfile
# Propriétaire : Marouane
FROM php:8.3-apache

# Extensions demandées par Laravel et MariaDB (comme en développement)
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libicu-dev libzip-dev \
    && docker-php-ext-install pdo_mysql intl zip opcache \
    && a2enmod rewrite \
    && { a2dismod -f mpm_event mpm_worker || true; } \
    && a2enmod mpm_prefork \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Seul le dossier public/ est exposé ; mêmes réglages PHP qu'en développement
COPY docker/php/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/php.ini /usr/local/etc/php/conf.d/bivouak.ini

WORKDIR /var/www/html

# 1. Les dépendances d'abord (mises en cache tant que composer.lock ne change pas)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

# 2. Puis le code
COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/app/public storage/framework/cache storage/framework/sessions \
                storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/railway/entrypoint.sh /usr/local/bin/entrypoint-railway
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint-railway && chmod +x /usr/local/bin/entrypoint-railway

ENTRYPOINT ["entrypoint-railway"]
CMD ["apache2-foreground"]
