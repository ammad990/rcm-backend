#!/bin/bash
echo "🎬 BACKEND entrypoint.sh: [$(whoami)] [PHP $(php -r 'echo phpversion();')]"

#echo "🎬 BACKEND Start php-fpm"
#php-fpm -F

#composer config --no-plugins allow-plugins.php-http/discovery true
#composer require laravel/telescope
#php artisan telescope:install
#php artisan migrate:refresh --path=vendor/laravel/telescope/database/migrations
##php artisan passport:keys
#php artisan migrate

sed -i "s/\'web\',/\'web\', \'auth\.basic\',/g"  /var/www/backend/config/telescope.php

#echo "🎬 BACKEND start supervisord"
#supervisord -c /etc/supervisord.conf

composer global require phpunit/phpunit

php artisan test
