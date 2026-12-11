# Deploy Website Desa Kamiri ke VPS (Domain Gratis DuckDNS)

Panduan ini menyiapkan demo online di VPS dengan domain gratis `*.duckdns.org`.  
Nanti saat domain `desa.id` sudah dibeli, cukup ganti DNS + `APP_URL`.

> Aplikasi: Laravel 13 + Inertia React + Filament.  
> Kebutuhan server: **PHP 8.3+**, Composer, MySQL/MariaDB, Nginx, Node.js (untuk build).

---

## 1) Siapkan domain gratis (DuckDNS)

1. Buka https://www.duckdns.org dan login (GitHub/Google).
2. Buat subdomain, contoh: `desa-kamiri` → menjadi `desa-kamiri.duckdns.org`.
3. Isi kolom **current ip** dengan **IP publik VPS** Anda, lalu Save.
4. Pastikan DNS sudah mengarah:
   ```bash
   ping desa-kamiri.duckdns.org
   ```

---

## 2) Siapkan VPS (Ubuntu/Debian)

Login SSH ke VPS, lalu install paket dasar (contoh Ubuntu):

```bash
sudo apt update
sudo apt install -y nginx mysql-server git unzip curl
```

Install PHP 8.3 + ekstensi yang dibutuhkan Laravel:

```bash
sudo apt install -y php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-intl php8.3-bcmath
```

Install Composer (jika belum ada): https://getcomposer.org/download/

Install Node.js LTS (untuk `npm run build`):

```bash
curl -fsSL https://deb.nodesource.com/setup_lts.x | sudo -E bash -
sudo apt install -y nodejs
```

> Alternatif: build aset di laptop (`npm run build`) lalu upload folder `public/build` ke VPS, sehingga VPS tidak wajib punya Node.js.

---

## 3) Siapkan database MySQL

```bash
sudo mysql
```

```sql
CREATE DATABASE web_desa_kamiri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'desa_kamiri'@'127.0.0.1' IDENTIFIED BY 'GANTI_PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON web_desa_kamiri.* TO 'desa_kamiri'@'127.0.0.1';
FLUSH PRIVILEGES;
EXIT;
```

---

## 4) Upload / clone project ke VPS

```bash
sudo mkdir -p /var/www
cd /var/www
sudo git clone <URL_REPO_ANDA> web_lomba_desa
cd web_lomba_desa
```

Salin env produksi:

```bash
cp deploy/.env.production.example .env
nano .env
```

Wajib diisi/cek:
- `APP_URL=https://desa-kamiri.duckdns.org` (sesuai subdomain Anda)
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `APP_ENV=production`, `APP_DEBUG=false`

---

## 5) Install, migrate, build

Jalankan script deploy:

```bash
bash deploy/deploy.sh
```

> Jika muncul error format baris (`^M` / bad interpreter) karena file dibuat di Windows, jalankan sekali: `sed -i 's/\r$//' deploy/deploy.sh`.

Atau manual:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
php artisan config:cache route:cache view:cache
```

Jika butuh data demo/role awal (seeder proyek):

```bash
php artisan db:seed --force
```

> Catatan: data demo proyek ini berlabel **DEMO**. Jangan tampilkan data resmi palsu.

Set permission:

```bash
sudo chown -R www-data:www-data /var/www/web_lomba_desa/storage /var/www/web_lomba_desa/bootstrap/cache
sudo chmod -R ug+rw /var/www/web_lomba_desa/storage /var/www/web_lomba_desa/bootstrap/cache
```

---

## 6) Konfigurasi Nginx

```bash
sudo cp deploy/nginx-web-desa-kamiri.conf /etc/nginx/sites-available/web-desa-kamiri
sudo nano /etc/nginx/sites-available/web-desa-kamiri
```

Ganti:
- `GANTI_DOMAIN` → `desa-kamiri.duckdns.org`
- (jika perlu) path `/var/www/web_lomba_desa`
- (jika perlu) socket PHP-FPM (`/run/php/php8.3-fpm.sock`)

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/web-desa-kamiri /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

Pastikan port 80/443 terbuka di firewall VPS.

---

## 7) HTTPS gratis (Let's Encrypt)

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d desa-kamiri.duckdns.org
```

Certbot akan otomatis mengatur HTTPS dan perpanjangan.

---

## 8) Cek hasil

- Website: `https://desa-kamiri.duckdns.org`
- Admin: `https://desa-kamiri.duckdns.org/admin/login`

Jika ada error, cek:

```bash
tail -n 100 storage/logs/laravel.log
sudo tail -n 100 /var/log/nginx/error.log
php artisan about
```

---

## 9) Nanti ganti ke domain resmi `desa.id`

Saat sudah beli domain `desa.id`:
1. Arahkan DNS domain (`A`/`AAAA`) ke IP VPS.
2. Ubah `APP_URL=https://namadesa.desa.id` di `.env`.
3. Ubah `server_name` di Nginx (bisa tambahkan domain baru).
4. Jalankan:
   ```bash
   php artisan config:clear && php artisan config:cache
   sudo certbot --nginx -d namadesa.desa.id
   sudo systemctl reload nginx
   ```
5. (Opsional) redirect domain DuckDNS lama ke domain baru.

---

## Catatan penting

- **Jangan commit `.env`** (sudah di-ignore).
- Berkas sensitif (permohonan layanan/pengaduan/PPID) disimpan di disk `private` (bukan `public`).
- Data demo di aplikasi berlabel **DEMO**; jangan diganti menjadi klaim data resmi tanpa verifikasi.
- Untuk update versi berikutnya di VPS: `git pull && bash deploy/deploy.sh`.
