#!/bin/sh
# Au premier démarrage : installe les dépendances et crée la clé de l'application
set -e
cd /var/www/html
if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi
if [ -f .env ] && ! grep -q '^APP_KEY=base64' .env; then
    php artisan key:generate --force
fi
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
exec "$@"
