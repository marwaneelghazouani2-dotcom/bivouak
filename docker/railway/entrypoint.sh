#!/bin/sh
# Démarrage d'un conteneur sur Railway (site web ou planificateur des agents) — Propriétaire : Marouane
set -e
cd /var/www/html

# Railway impose le port d'écoute avec la variable PORT : Apache doit l'utiliser
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Les photos sont dans un volume Railway monté sur storage/app/public
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
php artisan storage:link --force >/dev/null 2>&1 || true
chown -R www-data:www-data storage bootstrap/cache

# Configuration et vues mises en cache (les variables viennent de Railway)
php artisan config:cache
php artisan view:cache

exec "$@"
