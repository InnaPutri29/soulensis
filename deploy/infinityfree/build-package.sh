#!/usr/bin/env bash
# Build an upload package for InfinityFree (free shared hosting: no SSH, no Composer, no symlinks, no cron).
# Run on the developer laptop from Git Bash (XAMPP MySQL must be running):
#
#   bash deploy/infinityfree/build-package.sh
#
# Optional environment variables (otherwise placeholders go into .env and can be edited in the File Manager):
#   PHP_TARGET=8.3|8.4   PHP version shown in the InfinityFree panel (default 8.3; 8.3 packages also run on 8.4)
#   APP_URL=https://soulensis.infinityfreeapp.com
#   DB_HOST=sql123.infinityfree.com DB_NAME=if0_123_soulensis DB_USER=if0_123 DB_PASS=...
#   OUT=/d/soulensis-infinityfree
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
OUT="${OUT:-/d/soulensis-infinityfree}"
PHP_TARGET="${PHP_TARGET:-8.3}"
MYSQL_BIN="${MYSQL_BIN:-/c/xampp/mysql/bin}"
EXPORT_DB=soulensis_export
cd "$ROOT"

if [[ -n "$(git status --porcelain --untracked-files=no)" ]]; then
    echo "!! There are uncommitted changes; the package is built from the last commit (HEAD)."
fi

echo "==> Clean output folder ${OUT}"
rm -rf "$OUT"
mkdir -p "$OUT/app"

echo "==> Frontend build"
mv public/hot public/hot.building 2>/dev/null || true
npm run build
mv public/hot.building public/hot 2>/dev/null || true

echo "==> Export code (HEAD)"
git archive HEAD | tar -x -C "$OUT/app"
cp -r public/build "$OUT/app/public/"
rm -rf "$OUT/app/deploy" "$OUT/app/tests" "$OUT/app/.github"

echo "==> PHP packages for PHP ${PHP_TARGET} (no dev tools)"
cd "$OUT/app"
if [[ "$PHP_TARGET" != "8.4" ]]; then
    composer config platform.php "${PHP_TARGET}.0"
    composer update --no-dev --optimize-autoloader --no-scripts --no-interaction --no-progress
else
    composer install --no-dev --optimize-autoloader --no-scripts --no-interaction --no-progress
fi
php artisan package:discover --ansi
php artisan filament:assets
php artisan livewire:publish --assets 2>/dev/null || true

echo "==> .env"
APP_KEY="$(php artisan key:generate --show --no-ansi)"
ADMIN_PASSWORD="$(php -r 'echo substr(str_replace(["/","+","="],"",base64_encode(random_bytes(18))),0,16);')"
cat > .env <<ENV
APP_NAME=Soulensis
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_URL=${APP_URL:-https://ISI-ALAMAT-WEBSITE.infinityfreeapp.com}
APP_LOCALE=id
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=${DB_HOST:-ISI_MySQL_Hostname}
DB_PORT=3306
DB_DATABASE=${DB_NAME:-ISI_MySQL_Database_Name}
DB_USERNAME=${DB_USER:-ISI_MySQL_Username}
DB_PASSWORD=${DB_PASS:-ISI_MySQL_Password}

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
PUBLIC_UPLOADS_IN_PUBLIC=true

MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@soulensis.id"
MAIL_FROM_NAME=Soulensis

PAYMENT_DRIVER=mock
SHIPPING_DRIVER=mock

ADMIN_EMAIL=admin@soulensis.id
ADMIN_PATH=admin
ENV
mkdir -p public/storage
rm -rf bootstrap/cache/config.php bootstrap/cache/routes-*.php

echo "==> Root .htaccess (website runs from htdocs; everything is served from public/)"
cat > .htaccess <<'HTA'
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
HTA

echo "==> Database export (fresh catalog, FAQ, pages, admin)"
cd "$ROOT"
"$MYSQL_BIN/mysql.exe" -uroot -e "DROP DATABASE IF EXISTS ${EXPORT_DB}; CREATE DATABASE ${EXPORT_DB} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
DB_DATABASE="$EXPORT_DB" ADMIN_PASSWORD="$ADMIN_PASSWORD" php artisan migrate --force --no-interaction
DB_DATABASE="$EXPORT_DB" ADMIN_PASSWORD="$ADMIN_PASSWORD" php artisan db:seed --class=SoulensisCatalogSeeder --force --no-interaction
"$MYSQL_BIN/mysqldump.exe" -uroot --single-transaction --skip-comments --skip-add-locks --no-tablespaces "$EXPORT_DB" \
    | grep -v 'enable the sandbox mode' > "$OUT/database.sql"
"$MYSQL_BIN/mysql.exe" -uroot -e "DROP DATABASE ${EXPORT_DB};"

echo "==> Zip parts (max ~7 MB each, for the web File Manager)"
python "$ROOT/deploy/infinityfree/make_zips.py" "$OUT/app" "$OUT/upload"
cp "$ROOT/deploy/infinityfree/extract.php" "$OUT/upload/extract.php"

cat > "$OUT/ADMIN.txt" <<TXT
Admin URL      : (alamat website)/admin
Admin email    : admin@soulensis.id
Admin password : ${ADMIN_PASSWORD}
TXT

FILES=$(find "$OUT/app" -type f | wc -l)
echo
echo "================================================================"
echo " Package ready in ${OUT}"
echo "   upload/      -> upload all files to htdocs, then open /extract.php"
echo "   database.sql -> import in phpMyAdmin"
echo "   ADMIN.txt    -> admin login (password: ${ADMIN_PASSWORD})"
echo " Files after extract: ${FILES}"
echo "================================================================"
