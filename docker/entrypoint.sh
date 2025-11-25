#!/bin/bash

echo "Esperando a que MySQL este listo..."
sleep 10

echo "Ejecutando migraciones..."
php artisan migrate --force

echo "Creando usuario de prueba..."
php artisan db:seed --class=UsuarioPruebaSeeder --force

echo "Limpiando cache..."
php artisan config:cache
php artisan route:cache

echo "Iniciando PHP-FPM..."
php-fpm
