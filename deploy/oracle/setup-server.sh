#!/usr/bin/env bash
# One-time setup of a fresh Oracle Cloud "Always Free" Ubuntu VM (22.04 / 24.04, ARM or x86) for Soulensis.
#
#   sudo bash setup-server.sh <git-repo-url> [branch]
#
# Installs Nginx, PHP 8.4, MySQL, Composer, Node 22, a queue worker, the scheduler, HTTPS (Let's Encrypt)
# and a daily database backup, then deploys the app. Without a domain it uses <ip>.sslip.io, which points to
# this server's IP for free. Set DOMAIN=toko.example.com before running to use your own domain.
set -euo pipefail

REPO="${1:?Usage: sudo bash setup-server.sh <git-repo-url> [branch]}"
BRANCH="${2:-main}"
APP_DIR=/var/www/soulensis
PHP=8.4

if [[ $EUID -ne 0 ]]; then echo "Run with sudo."; exit 1; fi

PUBLIC_IP="$(curl -fsS https://ifconfig.me || curl -fsS https://api.ipify.org)"
DOMAIN="${DOMAIN:-${PUBLIC_IP//./-}.sslip.io}"
echo "==> Server IP ${PUBLIC_IP}, website will be https://${DOMAIN}"

echo "==> System packages"
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get upgrade -y
apt-get install -y software-properties-common ca-certificates curl git unzip nginx mysql-server \
    certbot python3-certbot-nginx supervisor iptables-persistent netfilter-persistent openssl cron

echo "==> PHP ${PHP}"
add-apt-repository -y ppa:ondrej/php
apt-get update -y
apt-get install -y php${PHP}-fpm php${PHP}-cli php${PHP}-mysql php${PHP}-mbstring php${PHP}-xml php${PHP}-curl \
    php${PHP}-zip php${PHP}-bcmath php${PHP}-intl php${PHP}-gd php${PHP}-opcache
cat > /etc/php/${PHP}/fpm/conf.d/99-soulensis.ini <<INI
upload_max_filesize = 10M
post_max_size = 12M
memory_limit = 256M
opcache.enable = 1
opcache.memory_consumption = 256
opcache.interned_strings_buffer = 16
opcache.max_accelerated_files = 20000
INI
systemctl restart php${PHP}-fpm

echo "==> Composer & Node.js"
command -v composer >/dev/null || curl -fsSL https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
if ! command -v node >/dev/null; then
    curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
    apt-get install -y nodejs
fi

echo "==> Swap (helps npm build on small machines)"
if ! swapon --show | grep -q /swapfile; then
    fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile && swapon /swapfile
    echo '/swapfile none swap sw 0 0' >> /etc/fstab
fi

echo "==> Firewall: open HTTP/HTTPS (Oracle Ubuntu images block them by default)"
for port in 80 443; do
    iptables -C INPUT -p tcp --dport "$port" -j ACCEPT 2>/dev/null || iptables -I INPUT 1 -p tcp --dport "$port" -j ACCEPT
done
netfilter-persistent save

echo "==> MySQL database"
DB_PASS="$(openssl rand -hex 16)"
mysql <<SQL
CREATE DATABASE IF NOT EXISTS soulensis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'soulensis'@'localhost' IDENTIFIED BY '${DB_PASS}';
ALTER USER 'soulensis'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON soulensis.* TO 'soulensis'@'localhost';
FLUSH PRIVILEGES;
SQL

echo "==> Code"
if [[ ! -d "$APP_DIR/.git" ]]; then
    git clone --branch "$BRANCH" "$REPO" "$APP_DIR"
fi
git config --global --add safe.directory "$APP_DIR"
cd "$APP_DIR"

echo "==> .env"
ADMIN_PASS=""
if [[ ! -f .env ]]; then
    cp .env.example .env
    ADMIN_PASS="$(openssl rand -base64 18 | tr -d '/+=' | cut -c1-16)"
    set_env() {
        if grep -qE "^#?\s*$1=" .env; then sed -i -E "s|^#?\s*$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi
    }
    set_env APP_ENV production
    set_env APP_DEBUG false
    set_env APP_URL "https://${DOMAIN}"
    set_env LOG_LEVEL warning
    set_env DB_CONNECTION mysql
    set_env DB_HOST 127.0.0.1
    set_env DB_PORT 3306
    set_env DB_DATABASE soulensis
    set_env DB_USERNAME soulensis
    set_env DB_PASSWORD "${DB_PASS}"
    set_env SESSION_SECURE_COOKIE true
    set_env ADMIN_PASSWORD "\"${ADMIN_PASS}\""
else
    # Keep the existing .env but give it the new database password.
    sed -i -E "s|^DB_PASSWORD=.*|DB_PASSWORD=${DB_PASS}|" .env
fi
chown -R www-data:www-data "$APP_DIR"

echo "==> Nginx"
cat > /etc/nginx/sites-available/soulensis <<NGINX
server {
    listen 80;
    listen [::]:80;
    server_name ${DOMAIN};
    root ${APP_DIR}/public;
    index index.php;
    charset utf-8;
    client_max_body_size 12M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    gzip on;
    gzip_types text/css application/javascript application/json image/svg+xml application/xml text/plain;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    # Hashed build files and images can be cached by browsers for a long time.
    location /build/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files \$uri =404;
    }

    location = /favicon.ico { access_log off; log_not_found off; }

    location ~ \.php\$ {
        fastcgi_pass unix:/run/php/php${PHP}-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
NGINX
ln -sf /etc/nginx/sites-available/soulensis /etc/nginx/sites-enabled/soulensis
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl reload nginx

echo "==> First deploy"
sudo -u www-data bash "$APP_DIR/deploy/oracle/deploy.sh"

echo "==> Queue worker (emails and background jobs)"
cat > /etc/supervisor/conf.d/soulensis-worker.conf <<SUP
[program:soulensis-worker]
command=/usr/bin/php ${APP_DIR}/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
stopwaitsecs=3600
stdout_logfile=${APP_DIR}/storage/logs/worker.log
redirect_stderr=true
SUP
supervisorctl reread
supervisorctl update

echo "==> Scheduler + daily database backup (kept 14 days)"
mkdir -p /var/backups/soulensis
cat > /etc/cron.d/soulensis <<CRON
* * * * * www-data cd ${APP_DIR} && php artisan schedule:run >> /dev/null 2>&1
30 2 * * * root mysqldump --single-transaction soulensis | gzip > /var/backups/soulensis/soulensis-\$(date +\%F).sql.gz && find /var/backups/soulensis -name '*.sql.gz' -mtime +14 -delete
CRON

echo "==> HTTPS certificate (Let's Encrypt)"
if certbot --nginx -d "$DOMAIN" --non-interactive --agree-tos --register-unsafely-without-email --redirect; then
    echo "HTTPS active."
else
    echo "!! HTTPS failed. Check that ports 80/443 are open in the Oracle Security List, then run:"
    echo "   sudo certbot --nginx -d ${DOMAIN} --redirect"
fi

echo
echo "================================================================"
echo " Soulensis is live: https://${DOMAIN}"
echo " Admin:             https://${DOMAIN}/admin"
if [[ -n "$ADMIN_PASS" ]]; then
echo " Admin email:       admin@soulensis.id"
echo " Admin password:    ${ADMIN_PASS}   <- save this now"
fi
echo "================================================================"
