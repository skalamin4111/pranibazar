#!/bin/bash
set -e

echo "Deploying application..."

# Enter maintenance mode
(php artisan down) || true

# Update codebase
git pull origin main

# Install dependencies based on lock file
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Migrate database
php artisan migrate --force

# Clear and cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Link storage and fix permissions
php artisan storage:link --force
chmod -R 775 storage bootstrap/cache
# chown -R www-data:www-data storage bootstrap/cache # Uncomment/Adjust based on server user

# Install and build frontend assets
npm install
npm run build

# Exit maintenance mode
php artisan up

echo "Application deployed!"
