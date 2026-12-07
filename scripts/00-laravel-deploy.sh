#!/usr/bin/env bash
# Runs on every container start (RUN_SCRIPTS=1 in the Dockerfile).
# Seeders are idempotent (firstOrCreate), so re-running --seed is safe.
set -e
cd /var/www/html

echo "Running composer install..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Running migrations + seed..."
php artisan migrate --force --seed --no-interaction

php artisan storage:link || true
php artisan config:clear
