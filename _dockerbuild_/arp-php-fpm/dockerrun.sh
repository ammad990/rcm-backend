#!/bin/bash
echo "🎬 BACKEND entrypoint.sh: [$(whoami)] [PHP $(php -r 'echo phpversion();')]"

echo "🎬 BACKEND Start php-fpm"
#php-fpm -F

#echo "🎬 BACKEND start supervisord"
supervisord -c /etc/supervisord.conf
