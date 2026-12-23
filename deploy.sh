#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR="/var/www/style-kids"
BRANCH="develop"
HEALTH_URL="http://127.0.0.1/up"

cd "$APP_DIR"

bring_up() {
  php artisan up >/dev/null 2>&1 || true
}

trap 'echo "Deploy failed, bringing the site back up"; bring_up' ERR

echo "==> Maintenance mode"
php artisan down --retry=60

echo "==> Pull ${BRANCH}"
git fetch origin "$BRANCH"
git checkout "$BRANCH"
git pull --ff-only origin "$BRANCH"

echo "==> PHP dependencies"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Frontend build"
npm ci
npm run build

echo "==> Migrations and storage link"
php artisan migrate --force
php artisan storage:link --force

echo "==> Cache"
php artisan optimize
php artisan queue:restart

echo "==> Permissions"
if sudo -n true 2>/dev/null; then
  sudo find storage bootstrap/cache -type d -exec chmod 775 {} \;
  sudo find storage bootstrap/cache -type f -exec chmod 664 {} \;
  sudo chown -R alex:www-data storage bootstrap/cache
else
  echo "sudo without password is unavailable; leaving current permissions"
fi

echo "==> Live"
php artisan up
trap - ERR

echo "==> Health check"
curl -fsS "$HEALTH_URL"
echo
echo "Deploy finished: $(git log -1 --oneline)"
