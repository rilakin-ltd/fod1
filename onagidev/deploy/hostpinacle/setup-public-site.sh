#!/bin/bash
# HostPinacle: document root locked to ~/public_html — run from onagidev/ after git pull.
set -euo pipefail

HOME_DIR="${HOME:-/home6/onagidev}"
DEPLOYPATH="${DEPLOYPATH:-$HOME_DIR/repositories/fod1/onagidev}"
WEBROOT="${WEBROOT:-$HOME_DIR/public_html}"

cd "$DEPLOYPATH"
test -f artisan
test -f .env

mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache

if [[ ! -f vendor/autoload.php ]]; then
  /opt/cpanel/composer/bin/composer install --no-dev --optimize-autoloader --no-interaction -d "$DEPLOYPATH" \
    || composer install --no-dev --optimize-autoloader --no-interaction -d "$DEPLOYPATH"
fi

PHP=/usr/local/bin/php
if ! grep -q '^APP_KEY=base64:' .env; then
  echo "APP_KEY missing in .env — run: php artisan key:generate (once, on the server only)."
  exit 1
fi

mkdir -p "$WEBROOT"
sed "s|__LARAVEL_ROOT__|$DEPLOYPATH|g" deploy/hostpinacle/public_html-index.php > "$WEBROOT/index.php"
cp -f deploy/hostpinacle/public_html.htaccess "$WEBROOT/.htaccess"
ln -sfn "$DEPLOYPATH/storage/app/public" "$WEBROOT/storage"

$PHP artisan migrate --force --no-interaction
$PHP artisan storage:link --force --no-interaction 2>/dev/null || true
$PHP artisan optimize --no-interaction

echo "OK: https://onagidev.net/ (DOMAIN_ROUTING=true → marketplace on apex)"