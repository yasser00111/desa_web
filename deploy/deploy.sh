#!/usr/bin/env bash
# Script deploy/update untuk VPS (Ubuntu/Debian).
# Jalankan dari root project: bash deploy/deploy.sh
# Pastikan .env sudah dikonfigurasi sebelum menjalankan pertama kali.

set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

echo "==> [1/8] Masuk ke direktori aplikasi: $APP_DIR"

echo "==> [2/8] Pull kode terbaru (jika repo git)"
if [ -d .git ]; then
  git pull --ff-only
else
  echo "    (bukan repo git, lewati git pull)"
fi

echo "==> [3/8] Install dependency PHP (production)"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> [4/8] Install dependency Node & build aset"
if command -v npm >/dev/null 2>&1; then
  npm ci
  npm run build
else
  echo "    PERINGATAN: npm tidak ditemukan. Build aset di lokal lalu upload folder public/build."
fi

echo "==> [5/8] Pastikan APP_KEY ada"
if ! grep -q "^APP_KEY=base64:" .env; then
  php artisan key:generate --force
fi

echo "==> [6/8] Migrasi database & storage link"
php artisan migrate --force
php artisan storage:link || true

echo "==> [7/8] Cache konfigurasi Laravel"
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> [8/8] Set permission (sesuaikan user web server jika perlu)"
# sudo chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rw storage bootstrap/cache

echo "==> Deploy selesai. Cek: php artisan about"
php artisan about || true
