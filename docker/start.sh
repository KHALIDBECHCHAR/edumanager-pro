#!/bin/bash
set -e

cd /var/www/html

# Cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Seed database
php artisan db:seed --force

# Start Apache
apache2-foreground
