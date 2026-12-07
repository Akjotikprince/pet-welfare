#!/usr/bin/env bash
set -e

# Use the PORT assigned by PaaS (Render/Railway), defaulting to 8080
PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Cache Laravel configuration, routes, and views for production performance
php artisan config:clear
php artisan route:cache
php artisan view:cache

# Optionally run migrations and seed demo data when RUN_MIGRATIONS=true
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
    php artisan db:seed --force
fi

# Start Apache in the foreground
exec apache2-foreground
