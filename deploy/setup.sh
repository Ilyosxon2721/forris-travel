#!/usr/bin/env bash
# ─────────────────────────────────────────────────────────────────────────────
# Forris Travel — First-time server setup (Ubuntu 22.04)
# Run once as root after provisioning the VPS.
# ─────────────────────────────────────────────────────────────────────────────
set -euo pipefail

APP_DIR="/var/www/forris-travel"
DOMAIN="forristravel.uz"
DB_NAME="forris_travel"
DB_USER="forris_db_user"

# ── 1. System packages ────────────────────────────────────────────────
apt-get update && apt-get upgrade -y
apt-get install -y nginx mysql-server redis-server supervisor certbot \
    python3-certbot-nginx git curl unzip

# ── 2. PHP 8.2 + extensions ──────────────────────────────────────────
add-apt-repository ppa:ondrej/php -y
apt-get install -y php8.2-fpm php8.2-cli php8.2-mysql php8.2-redis \
    php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd \
    php8.2-intl php8.2-bcmath php8.2-imagick

# ── 3. Composer ───────────────────────────────────────────────────────
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# ── 4. Node.js 20 LTS ────────────────────────────────────────────────
curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt-get install -y nodejs

# ── 5. MySQL: create database & user ─────────────────────────────────
mysql -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY 'CHANGE_ME';"
mysql -e "GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

# ── 6. Redis config: requirepass ─────────────────────────────────────
sed -i 's/# requirepass foobared/requirepass REDIS_PASS_HERE/' /etc/redis/redis.conf
systemctl restart redis-server

# ── 7. Clone repository ───────────────────────────────────────────────
mkdir -p "$APP_DIR"
git clone https://github.com/YOUR_ORG/forris-travel.git "$APP_DIR"
chown -R www-data:www-data "$APP_DIR"

# ── 8. App setup ──────────────────────────────────────────────────────
cd "$APP_DIR"
cp deploy/.env.production .env
# EDIT .env manually: set DB_PASSWORD, REDIS_PASSWORD, mail creds, payment keys
nano .env

composer install --no-dev --optimize-autoloader --no-interaction
npm ci --omit=dev && npm run build

php8.2 artisan key:generate
php8.2 artisan migrate --force
php8.2 artisan storage:link
php8.2 artisan config:cache && php8.2 artisan route:cache && php8.2 artisan view:cache

# ── 9. Nginx ──────────────────────────────────────────────────────────
cp deploy/nginx.conf /etc/nginx/sites-available/forris-travel
ln -sf /etc/nginx/sites-available/forris-travel /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

# ── 10. SSL ───────────────────────────────────────────────────────────
certbot --nginx -d "$DOMAIN" -d "www.$DOMAIN" --non-interactive --agree-tos -m admin@forristravel.uz
# Auto-renew cron is added by certbot automatically

# ── 11. Supervisor ────────────────────────────────────────────────────
cp deploy/supervisor-worker.conf /etc/supervisor/conf.d/forris-worker.conf
supervisorctl reread && supervisorctl update
supervisorctl start forris-worker:*

# ── 12. Permissions ───────────────────────────────────────────────────
chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

echo "✓ Setup complete! Check https://$DOMAIN"
