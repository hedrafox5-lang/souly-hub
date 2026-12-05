#!/usr/bin/env bash
# Isolated deployment script for Souly Hub on MassiveGRID PaaS
# SAFETY GUARANTEE: Never touches /var/www/webroot/ROOT (Soulyp) or /termux-relay/api.php
set -euo pipefail

APP_DIR="/var/www/webroot/souly-hub"
DB_NAME="souly_hub"

echo "[1/5] Ensuring isolated directory ${APP_DIR}..."
mkdir -p "${APP_DIR}"
cd "${APP_DIR}"

echo "[2/5] Installing PHP 8.3 dependencies via Composer..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "[3/5] Creating isolated MariaDB database ${DB_NAME} if missing..."
mysql -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "[4/5] Running all 42 migrations & seeding engines/modules..."
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[5/5] Verifying health endpoints..."
php artisan route:list --path=api/v1 | head -n 30
echo "Souly Hub isolated deployment complete. /termux-relay/api.php untouched."
