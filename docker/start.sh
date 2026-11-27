#!/bin/bash
set -e

cd /var/www/html

# Update Apache port to use Railway's $PORT
PORT=${PORT:-80}
sed -i "s/Listen 80/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/:80>/:$PORT>/" /etc/apache2/sites-available/000-default.conf

# Generate app key if not set
php artisan config:clear

# Run migrations
php artisan migrate --force || true

# Seed database
php artisan db:seed --force || true

# Cache for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Apache
apache2-foreground
