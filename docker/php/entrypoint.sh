#!/bin/sh
cd /var/www/html
if [ ! -d "vendor" ]; then
    composer install --no-interaction --prefer-dist
fi
exec php-fpm
