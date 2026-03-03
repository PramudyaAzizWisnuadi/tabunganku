# Panduan Deployment ke cPanel

Panduan lengkap untuk deploy aplikasi **Tabunganku** ke cPanel menggunakan Git Version Control.

## Persyaratan

Sebelum mulai, pastikan hosting cPanel Anda memiliki:

- **PHP 8.2 atau lebih tinggi**
- **Composer** (biasanya sudah tersedia di cPanel)
- **Node.js & NPM** (untuk build assets)
- **MySQL/MariaDB Database**
- **Git** (untuk version control)
- **SSH Access** (opsional, tapi sangat disarankan)

### PHP Extensions yang Dibutuhkan:
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML

---

## Langkah-Langkah Deployment

### 1. Setup Database di cPanel

1. Login ke **cPanel**
2. Buka **MySQL Databases**
3. Buat database baru (misal: `tabunganku_db`)
4. Buat user database baru
5. Assign user ke database dengan **All Privileges**
6. Catat: **Database Name**, **Database User**, **Password**, **Host** (biasanya `localhost`)

---

### 2. Clone Repository dari GitHub

#### A. Menggunakan Git Version Control di cPanel (Recommended)

1. Login ke **cPanel**
2. Buka **Git™ Version Control**
3. Klik **Create**
4. Isi form:
   - **Clone URL**: `https://github.com/PramudyaAzizWisnuadi/tabunganku.git`
   - **Repository Path**: `repositories/tabunganku`
   - **Repository Name**: `tabunganku`
5. Klik **Create**

#### B. Atau Menggunakan SSH (Alternatif)

```bash
cd ~
git clone https://github.com/PramudyaAzizWisnuadi/tabunganku.git
```

---

### 3. Setup Document Root

**PENTING**: Document root harus mengarah ke folder `public` dari aplikasi Laravel.

1. Buka **cPanel → Domains**
2. Pilih domain Anda
3. Edit **Document Root** menjadi: `repositories/tabunganku/public`
   atau `tabunganku/public` (sesuaikan dengan lokasi clone Anda)
4. Save

---

### 4. Setup File Environment (.env)

#### Via File Manager (cPanel):

1. Buka **File Manager** di cPanel
2. Navigate ke folder `repositories/tabunganku` (atau sesuai lokasi clone)
3. Copy file `.env.example` menjadi `.env`
4. Edit file `.env`:

```env
APP_NAME=Tabunganku
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=tabunganku_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

⚠️ **Ganti**:
- `DB_DATABASE` = nama database yang Anda buat
- `DB_USERNAME` = username database
- `DB_PASSWORD` = password database
- `APP_URL` = URL domain Anda

#### Via SSH (Lebih Cepat):

```bash
cd ~/repositories/tabunganku
cp .env.example .env
nano .env  # atau gunakan editor lain
```

---

### 5. Jalankan Script Deployment

#### Via SSH (Recommended):

```bash
cd ~/repositories/tabunganku
chmod +x deploy.sh
./deploy.sh
```

Script akan otomatis:
- Install Composer dependencies
- Generate APP_KEY
- Install NPM dependencies
- Build assets (Vite)
- Create storage symlink
- Run migrations
- Set permissions
- Cache config

#### Atau Manual (jika tidak bisa SSH):

Gunakan **Terminal** di cPanel:

```bash
cd ~/repositories/tabunganku

# Install composer dependencies
composer install --optimize-autoloader --no-dev

# Generate APP_KEY
php artisan key:generate

# Install NPM & Build (jika ada akses npm)
npm install
npm run build

# Storage link
php artisan storage:link

# Run migrations
php artisan migrate --force

# Cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

---

### 6. Build Assets (Jika NPM Tidak Tersedia di Hosting)

Jika hosting tidak support Node.js/NPM, build assets di local terlebih dahulu:

**Di komputer lokal:**

```bash
npm run build
```

Kemudian upload folder `public/build` ke server melalui FTP/File Manager.

---

### 7. Setup Permissions

Pastikan folder berikut memiliki permission yang benar:

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 755 public/storage
```

Via File Manager: Klik kanan folder → Change Permissions → 755

---

### 8. Setup Cron Job (Opsional)

Jika menggunakan Laravel Scheduler:

1. Buka **cPanel → Cron Jobs**
2. Tambahkan cron job:

```bash
* * * * * cd /home/username/repositories/tabunganku && php artisan schedule:run >> /dev/null 2>&1
```

Ganti `/home/username/` dengan path yang sesuai.

---

## Update Aplikasi (Pull Changes)

Ketika ada update di repository GitHub:

### Via Git Version Control cPanel:

1. Buka **Git™ Version Control**
2. Pilih repository `tabunganku`
3. Klik **Manage**
4. Klik **Pull or Deploy** → **Update from Remote**

### Via SSH:

```bash
cd ~/repositories/tabunganku
git pull origin main
./deploy.sh
```

### Via Terminal cPanel:

```bash
cd ~/repositories/tabunganku
git pull origin main
composer install --optimize-autoloader --no-dev
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Troubleshooting

### Error 500 (Internal Server Error)

1. Cek file `.env` sudah benar
2. Cek APP_KEY sudah ter-generate
3. Cek permissions folder `storage` dan `bootstrap/cache`
4. Cek error log di `storage/logs/laravel.log`

### White Screen / Blank Page

1. Set `APP_DEBUG=true` di `.env` untuk lihat error
2. Cek Document Root mengarah ke folder `public`
3. Cek PHP version >= 8.2

### Database Connection Error

1. Cek credentials di `.env`
2. Pastikan database sudah dibuat
3. Pastikan user database punya akses ke database
4. Test koneksi database

### Storage Link Error

Jika `php artisan storage:link` gagal, buat manual:

```bash
cd public
ln -s ../storage/app/public storage
```

### NPM Build di Local Tidak Ter-upload

Pastikan folder `public/build` di-upload dengan benar ke server.

### Permission Denied

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

---

## Keamanan Production

1. ✅ Set `APP_DEBUG=false` di production
2. ✅ Set `APP_ENV=production`
3. ✅ Gunakan HTTPS
4. ✅ Backup database secara berkala
5. ✅ Update dependencies secara berkala
6. ✅ Monitor error logs di `storage/logs/`
7. ✅ Gunakan strong password untuk database

---

## File Structure di cPanel

```
~/
├── public_html/              # Atau www/
│   └── (arahkan ke tabunganku/public via Document Root)
├── repositories/             # Atau folder lain
│   └── tabunganku/
│       ├── app/
│       ├── public/           ← Document Root mengarah ke sini
│       ├── resources/
│       ├── routes/
│       ├── storage/
│       ├── .env              ← File konfigurasi
│       ├── composer.json
│       └── ...
```

---

## Kontak & Support

Jika ada masalah, cek:
- Error log: `storage/logs/laravel.log`
- PHP error log di cPanel
- Hubungi support hosting untuk masalah server

---

## Checklist Deployment ✅

- [ ] Database sudah dibuat
- [ ] File `.env` sudah dikonfigurasi
- [ ] Document Root mengarah ke `public/`
- [ ] PHP Version >= 8.2
- [ ] Composer dependencies ter-install
- [ ] NPM dependencies ter-build
- [ ] APP_KEY sudah ter-generate
- [ ] Database migrations sudah dijalankan
- [ ] Storage link sudah dibuat
- [ ] Permissions sudah diset (755)
- [ ] Config sudah di-cache
- [ ] `APP_DEBUG=false` di production
- [ ] Aplikasi bisa diakses via browser

---

**Happy Deploying! 🚀**
