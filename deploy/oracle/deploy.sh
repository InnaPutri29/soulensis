#!/usr/bin/env bash
# Pull the latest code and rebuild. Run on the server as the web user:
#   sudo -u www-data bash /var/www/soulensis/deploy/oracle/deploy.sh
set -euo pipefail
cd "$(dirname "$0")/../.."

export HOME="${HOME:-/var/www}"
export COMPOSER_HOME="${COMPOSER_HOME:-$PWD/storage/.composer}"
export npm_config_cache="${npm_config_cache:-$PWD/storage/.npm}"

echo "==> Maintenance mode"
php artisan down --retry=15 2>/dev/null || true
trap 'php artisan up 2>/dev/null || true' EXIT

echo "==> Code"
git pull --ff-only

echo "==> PHP dependencies"
composer install --no-dev --optimize-autoloader --no-interaction --no-progress

grep -qE '^APP_KEY=.+' .env || php artisan key:generate --force

echo "==> Frontend build"
npm ci --no-audit --no-fund
npm run build
rm -f public/hot

echo "==> Database"
php artisan migrate --force
# First deploy only: catalog, vouchers and the admin account.
if [[ "$(php artisan tinker --execute='echo App\Models\Product::count();' 2>/dev/null | tail -n1)" == "0" ]]; then
    php artisan db:seed --class=SoulensisCatalogSeeder --force
fi

echo "==> Caches"
php artisan storage:link 2>/dev/null || true
php artisan optimize
php artisan filament:optimize || true
php artisan queue:restart

echo "==> Done"
