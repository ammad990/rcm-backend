#!/bin/bash
echo "🎬 BACKEND entrypoint.sh: [$(whoami)] [PHP $(php -r 'echo phpversion();')]"

echo "🎬 BACKEND LIVE SETUP START! ($(date))"

echo "🎬 BACKEND Copy .env"
#cp /var/www/.docker/apps/backend/app/.env /var/www/backend/.env

echo "🎬 BACKEND folder permissions"
chmod -R o+w /var/www/backend/storage
chmod -R 775 /var/www/backend/storage
chmod -R o+w /var/www/backend/bootstrap/cache
chmod -R 775 /var/www/backend/bootstrap/cache

echo "🎬 BACKEND artisan storage"
if [ ! -L /var/www/backend/public/storage ]; then
        php artisan storage:link
fi

echo "🎬 BACKEND Composer Install"
# Install laravel dependencies with composer
composer install

echo "🎬 BACKEND Generate App Key"
# Install laravel dependencies with composer
php artisan key:generate

#echo "🎬 BACKEND artisan migrate"
##### Run database migrations frsh first time
#php artisan migrate:fresh --seed

echo "🎬 BACKEND artisan optimize clear"
# Run optimization commands for laravel
php artisan optimize:clear

echo "🎬 LIVE artisan passport"
#php artisan passport:keys

echo "🎬 BACKEND LIVE SETUP FINSHED! ($(date))"
