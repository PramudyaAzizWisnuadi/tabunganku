# 💰 Tabunganku

**Tabunganku** adalah aplikasi web untuk manajemen tabungan pribadi yang modern, user-friendly, dan responsif. Dibangun dengan teknologi terkini untuk pengalaman pengelolaan keuangan yang lebih baik.

<p align="center">
<img src="https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
<img src="https://img.shields.io/badge/Vue.js-3.4-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white" alt="Vue 3">
<img src="https://img.shields.io/badge/Inertia.js-2.0-9553E9?style=for-the-badge&logo=inertia&logoColor=white" alt="Inertia.js">
<img src="https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
</p>

---

## ✨ Fitur Utama

- ✅ **Autentikasi User** - Login & Register yang aman
- 💵 **CRUD Transaksi** - Tambah, Edit, Hapus data tabungan
- 📊 **Dashboard Statistik** - Total saldo, pemasukan, dan pengeluaran
- 📸 **Upload Lampiran** - Upload bukti transfer/transaksi (gambar)
- 📅 **Filter & Sorting** - Filter berdasarkan tanggal, tipe, dan sorting data
- 📑 **Export Excel** - Export data tabungan ke format Excel
- 🎨 **Modern UI** - Desain minimalis dengan Tailwind CSS
- 📱 **Responsive** - Support desktop, tablet, dan mobile
- 🔍 **Password Toggle** - Lihat/sembunyikan password saat login/register
- 📈 **Recent Transactions** - Lihat transaksi terbaru di dashboard

---

## 🛠️ Tech Stack

### Backend
- **Laravel 12.0** - PHP Framework
- **Inertia.js 2.0** - Modern monolith stack
- **SQLite** - Database
- **Laravel Excel** - Export to Excel

### Frontend
- **Vue 3.4** - Progressive JavaScript framework (Composition API)
- **Tailwind CSS 4.0** - Utility-first CSS framework
- **Vite** - Frontend build tool

---

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite atau MySQL/PostgreSQL
- Extensions: fileinfo, mbstring, openssl, PDO, tokenizer, XML

---

## 🚀 Instalasi (Development)

### 1. Clone Repository

```bash
git clone https://github.com/PramudyaAzizWisnuadi/tabunganku.git
cd tabunganku
```

### 2. Install Dependencies

```bash
# Install Composer dependencies
composer install

# Install NPM dependencies
npm install
```

### 3. Setup Environment

```bash
# Copy .env example
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Setup Database

Edit file `.env` sesuai kebutuhan:

```env
DB_CONNECTION=sqlite
# Atau jika menggunakan MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=tabunganku
# DB_USERNAME=root
# DB_PASSWORD=
```

Untuk SQLite, buat file database:

```bash
touch database/database.sqlite
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Build Assets

```bash
npm run build
```

### 8. Run Development Server

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (untuk hot reload)
npm run dev
```

Aplikasi akan tersedia di: **http://localhost:8000**

---

## 📦 Deployment ke Production

### Deploy ke cPanel

Lihat panduan lengkap deployment di **[DEPLOYMENT.md](DEPLOYMENT.md)**

Ringkasan:
1. Setup database di cPanel
2. Clone repository via Git Version Control
3. Setup Document Root ke folder `public`
4. Konfigurasi file `.env`
5. Run script deployment: `./deploy.sh`

---

## 📖 Cara Penggunaan

### 1. Register & Login
- Buat akun baru atau login dengan akun yang sudah ada

### 2. Dashboard
- Lihat statistik total saldo, pemasukan, pengeluaran
- Lihat 5 transaksi terbaru

### 3. Kelola Data Tabungan
- **Tambah**: Klik "Tambah Data", isi form, upload lampiran (opsional)
- **Edit**: Klik tombol edit pada data, update informasi
- **Hapus**: Klik tombol hapus untuk menghapus data

### 4. Filter & Export
- Filter berdasarkan tanggal mulai dan tanggal akhir
- Sort berdasarkan tanggal, tipe, atau jumlah
- Export data ke Excel dengan klik tombol "Export Excel"

---

## 🗂️ Struktur Database

### Tabel `users`
- id
- name
- email
- password
- timestamps

### Tabel `tabungan`
- id
- user_id
- tanggal
- tipe (pemasukan/pengeluaran)
- kategori
- jumlah
- keterangan
- lampiran (file path)
- timestamps

---

## 🎨 Screenshots

> Coming soon...

---

## 🤝 Kontribusi

Kontribusi, issues, dan feature requests sangat diterima!

1. Fork repository
2. Buat branch: `git checkout -b feature/AmazingFeature`
3. Commit changes: `git commit -m 'Add some AmazingFeature'`
4. Push to branch: `git push origin feature/AmazingFeature`
5. Open Pull Request

---

## 📝 To-Do / Roadmap

- [ ] Fitur kategori custom
- [ ] Grafik/Chart statistik
- [ ] Export PDF
- [ ] Notifikasi
- [ ] Target tabungan
- [ ] Multi-currency support

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Author

**Pramudya Aziz Wisnuadi**

- GitHub: [@PramudyaAzizWisnuadi](https://github.com/PramudyaAzizWisnuadi)

---

## 🙏 Acknowledgments

Built with ❤️ using:

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [Vue.js](https://vuejs.org) - The Progressive JavaScript Framework
- [Inertia.js](https://inertiajs.com) - The Modern Monolith
- [Tailwind CSS](https://tailwindcss.com) - A utility-first CSS framework
- [Laravel Excel](https://laravel-excel.com) - Supercharged Excel exports

---

**Made with ☕ & 💻 by Pramudya Aziz Wisnuadi**

