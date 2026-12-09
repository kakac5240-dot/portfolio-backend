#!/bin/sh
# Lancé au démarrage du conteneur, après les migrations : remplit la base si elle est vide
php /var/www/html/artisan db:seed --force
