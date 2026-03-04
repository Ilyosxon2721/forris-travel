#!/usr/bin/env bash
# ─────────────────────────────────────────────────────────────────────────────
# Forris Travel — Deploy Script
# Usage: ./deploy/deploy.sh
# Run from project root on the production server as www-data or deploy user.
# ─────────────────────────────────────────────────────────────────────────────
set -euo pipefail

APP_DIR="/var/www/forris-travel"
PHP="php8.2"

echo "==> Pulling latest code..."
git -C "$APP_DIR" pull origin main

echo "==> Installing Composer dependencies (no-dev)..."
composer install --no-dev --optimize-autoloader --no-interaction --working-dir="$APP_DIR"

echo "==> Installing NPM dependencies & building assets..."
cd "$APP_DIR"
npm ci --omit=dev
npm run build

echo "==> Putting app in maintenance mode..."
$PHP "$APP_DIR/artisan" down --refresh=15 --render="errors::503"

echo "==> Running migrations..."
$PHP "$APP_DIR/artisan" migrate --force

echo "==> Clearing & caching config/routes/views..."
$PHP "$APP_DIR/artisan" config:cache
$PHP "$APP_DIR/artisan" route:cache
$PHP "$APP_DIR/artisan" view:cache
$PHP "$APP_DIR/artisan" event:cache

echo "==> Generating sitemap..."
$PHP "$APP_DIR/artisan" sitemap:generate

echo "==> Setting permissions..."
chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

echo "==> Restarting queue workers..."
$PHP "$APP_DIR/artisan" queue:restart
supervisorctl reread
supervisorctl update
supervisorctl restart forris-worker:*

echo "==> Bringing app back online..."
$PHP "$APP_DIR/artisan" up

echo "✓ Deployment complete!"
