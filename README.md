# 🌴 AW Tour Operator — Platform Biro Perjalanan & Manajemen Wisata

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Vite](https://img.shields.io/badge/Vite-6.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](LICENSE)

Platform digital terintegrasi untuk **AW Tour Operator Surabaya**, dirancang untuk modernisasi operasional biro perjalanan wisata, otomasi penerimaan penawaran rombongan (*custom quotation*), etalase paket wisata (*open trip* & *destinasi*), serta promosi produk UMKM lokal.

---

## 📌 Ringkasan & Arah Pengembangan Proyek

Platform ini dibangun untuk menyelesaikan friksi konvensional pada biro perjalanan wisata dengan fokus pada:

1. **Digitalisasi Penawaran Rombongan (*Custom Group Quotation*):**
   - Menghilangkan proses tawar-menawar manual yang lambat melalui form *multi-step* terstruktur.
   - Penerbitan otomatis **Nomor Tiket Permintaan** untuk kemudahan penelusuran status penawaran oleh klien rombongan (perusahaan, sekolah, instansi, atau komunitas).
2. **Ketersediaan Transparan (*Interactive Availability Calendar*):**
   - Kalender ketersediaan tanggal/armada (*booked dates*) interaktif yang dapat diakses publik guna mencegah *double-booking*.
3. **Pemberdayaan Ekonomi Lokal (*Etalase UMKM*):**
   - Etalase khusus produk oleh-oleh dan kerajinan khas daerah dari mitra UMKM lokal untuk diintegrasikan ke dalam paket perjalanan wisata.
4. **Sentralisasi Operasional (*Back-Office Admin Dashboard*):**
   - Pengelolaan alur penawaran masuk (*approval pipeline*), pembaruan status pemesanan, penjadwalan kalender, serta manajemen katalog destinasi dan produk UMKM.

---

## 🚀 Fitur Utama

### 👥 Sisi Pengunjung (Publik)
- **Halaman Utama (*Landing Page*):** *Showcase* layanan unggulan, testimoni, dan nilai tambah biro perjalanan.
- **Katalog Destinasi Wisata:** Informasi komprehensif terkait rute perjalanan, fasilitas, dan detail tiap destinasi.
- **Custom Group Quotation Builder:** Form multi-step dinamis untuk pengajuan paket rombongan kustom.
- **Jadwal Open Trip:** Informasi jadwal tur terbuka (*lead generation* wisatawan individual/kelompok kecil).
- **Etalase Produk UMKM:** Katalog produk oleh-oleh khas daerah mitra lokal.
- **Kalender Ketersediaan:** Pengecekan tanggal operasional yang sudah terisi (*booked*) atau masih tersedia.

### 🛡️ Sisi Pengelola (Admin Back-Office)
- **Dashboard Ringkasan & Metrik:** Statistik jumlah permintaan quotation, pesanan, dan status operasional.
- **Manajemen Permintaan (*Request Pipeline*):** Detail permintaan grup, verifikasi data, perubahan status (*pending, processed, approved, rejected*).
- **Pengelolaan Kalender Tanggal Terpesan:** Menandai dan mengunci tanggal operasional tur.
- **CRUD Destinasi Wisata:** Penambahan, modifikasi, dan manajemen visual destinasi.
- **CRUD Produk UMKM:** Pengelolaan katalog produk, harga, dan ketersediaan barang mitra.

---

## 🛠️ Tech Stack

- **Backend Framework:** [Laravel 11](https://laravel.com/)
- **Bahasa Pemrograman:** PHP >= 8.2
- **Frontend / UI:** Blade Templates, [Tailwind CSS 3.4](https://tailwindcss.com/), JavaScript (ES Modules)
- **Asset Bundler:** [Vite 6](https://vitejs.dev/)
- **Database:** SQLite (default lokal) / MySQL (rekomendasi *production*)
- **Task Runner / Concurrency:** Concurrently

---

## 📋 Prasyarat Sistem

Sebelum memulai instalasi, pastikan lingkungan lokal Anda telah terpasang:
- **PHP** versi 8.2 atau lebih baru
- Ekstensi PHP: `pdo_sqlite`, `mbstring`, `openssl`, `curl`, `xml`, `fileinfo`
- **Composer** (Dependency Manager PHP)
- **Node.js** (versi 18.x atau LTS terbaru) & **NPM**
- **Git**

---

## ⚙️ Panduan Setup Lokal (Step-by-Step)

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal:

### 1. Clone Repository
```bash
git clone https://github.com/Agnshaaaa/aw-tour-operator.git
cd aw-tour-operator
```

### 2. Install Dependensi
Pasang semua paket pustaka PHP dan JavaScript yang dibutuhkan:
```bash
# Dependensi PHP
composer install

# Dependensi Frontend (Node.js)
npm install
```

### 3. Konfigurasi Environment File
Salin template konfigurasi dan hasilkan Application Key unik:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database & Migrasi
Secara bawaan, konfigurasi lokal menggunakan **SQLite**. Buat file databasenya:

```bash
# Buat file database SQLite jika belum ada
touch database/database.sqlite
```

Jalankan migrasi tabel beserta *seeder* data awal (akun admin, kategori, destinasi, armada, dan open trip):
```bash
php artisan migrate --seed
```

> **Catatan jika menggunakan MySQL:**
> Ubah variabel berikut pada file `.env` sebelum menjalankan `migrate`:
> ```env
> DB_CONNECTION=mysql
> DB_HOST=127.0.0.1
> DB_PORT=3306
> DB_DATABASE=aw_tour_operator
> DB_USERNAME=root
> DB_PASSWORD=your_password
> ```

### 5. Buat Storage Symlink
Tautkan direktori penyimpanan publik untuk menangani berkas unggahan gambar/media:
```bash
php artisan storage:link
```

### 6. Menjalankan Server Lokal
Aplikasi menyediakan *concurrent runner* melalui Composer untuk menyalakan Laravel server, antrean, dan Vite secara bersamaan:

```bash
composer run dev
```

*Atau jika ingin menjalankan terminal secara terpisah:*
```bash
# Terminal 1: Laravel Web Server
php artisan serve

# Terminal 2: Vite Hot Reloading
npm run dev
```

Aplikasi sekarang dapat diakses melalui peramban web di:
**`http://localhost:8000`**

Untuk menjaga agar tautan masuk admin tidak tercantum di situs publik, atur nilai `ADMIN_PATH` di `.env` ke path privat yang hanya dibagikan kepada staf. Jangan gunakan nilai contoh `admin` pada server publik. Setelah mengubahnya, bersihkan cache konfigurasi dengan `php artisan config:clear`.

---

## 🔐 Kredensial Pengujian (Demo / Seeder)

Setelah menjalankan `php artisan migrate --seed`, akun admin bawaan berikut siap digunakan untuk mengakses dashboard manajemen:

| Role | URL Login | Email | Password |
|---|---|---|---|
| **Super Admin** | `http://localhost:8000/{ADMIN_PATH}/login` | `admin@awtour.com` | `admin123` |
| **Admin Operasional** | `http://localhost:8000/{ADMIN_PATH}/login` | `admin2@awtour.com` | `admin123` |

> ⚠️ **Peringatan Keamanan:** Akun di atas hanya untuk pengembangan lokal. Ganti kata sandi bawaan dan `ADMIN_PATH` sebelum staging/produksi. URL privat hanya mengurangi kemudahan penemuan; tetap gunakan autentikasi kuat, HTTPS, dan akses admin berbasis role.

---

## 📂 Struktur Direktori Utama

```plaintext
aw-tour-operator/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/         # Controller back-office & dashboard
│   │   │   └── Auth/          # Autentikasi sesi admin
│   │   └── Middleware/        # Proteksi rute & verifikasi role admin
│   └── Models/                # Model Eloquent (Destination, CustomRequest, UMKM, dll.)
├── database/
│   ├── migrations/            # Skema basis data
│   └── seeders/               # Data dummy & akun inisial
├── resources/
│   ├── css/                   # Asset styling (Tailwind CSS)
│   ├── js/                    # Modul script frontend
│   └── views/                 # Blade Templates (Halaman publik & admin)
├── routes/
│   └── web.php                # Rute aplikasi (Publik & Panel Admin)
└── tests/                     # Automated Test Suites (Unit & Feature)
```

---

## 🧪 Pengujian (*Testing*) & Kode Kualitas

Jalankan automated test suite untuk memastikan seluruh fitur berjalan dengan baik:
```bash
# Menjalankan PHPUnit test suite
php artisan test

# Format kode sesuai standar PSR-12 menggunakan Laravel Pint
./vendor/bin/pint
```

---

## 🚀 Deployment ke Production (Hostinger)

Platform ini di-hosting di **Hostinger** dengan domain **aw-top.com** menggunakan auto-deploy dari GitHub.

### ⚙️ Prasyarat Deployment

- Git repository terhubung ke GitHub
- Hostinger auto-deploy dikonfigurasi untuk pull dari branch `main`/`master`
- Domain sudah pointing ke Hostinger
- Database MySQL/PostgreSQL sudah dibuat di Hostinger
- SSL Certificate aktif (HTTPS)

---

### 📦 Cara 1: Deployment Manual

#### **Langkah-langkah:**

```bash
# 1. Pastikan di branch main/master
git checkout main
git pull origin main

# 2. Build production assets
npm install
npm run build

# 3. Verifikasi build berhasil
ls -la public/build/assets/
# Harus ada file: app-HASH.css dan app-HASH.js

# 4. Stage semua perubahan
git add .

# 5. Commit dengan pesan deskriptif
git commit -m "feat: add new feature XYZ"

# 6. Push ke GitHub (trigger auto-deploy)
git push origin main

# 7. Tunggu 1-2 menit untuk Hostinger auto-deploy

# 8. Verifikasi di browser
# Buka https://aw-top.com dan test fitur
```

#### **Post-Deployment (via SSH Hostinger):**

```bash
# Login SSH
ssh u123456@aw-top.com -p 65002

# Masuk ke directory project
cd domains/aw-top.com/public_html

# Clear dan cache ulang
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations (jika ada perubahan database)
php artisan migrate --force

# Check logs untuk error
tail -f storage/logs/laravel.log
```

---

### 🤖 Cara 2: Deployment Otomatis (Menggunakan Script)

Gunakan script `deploy.sh` untuk otomasi proses deployment.

#### **Setup Awal (Sekali Saja):**

```bash
# Pastikan script executable
chmod +x deploy.sh
```

#### **Cara Pakai:**

```bash
# Format:
./deploy.sh "commit message"

# Contoh:
./deploy.sh "feat: add booking form validation"
./deploy.sh "fix: resolve calendar display bug"
./deploy.sh "chore: update dependencies"
```

#### **Apa yang Dilakukan Script:**

Script ini akan otomatis:
1. ✅ Check apakah di branch yang benar
2. ✅ Pull latest changes dari origin
3. ✅ Install npm dependencies (jika ada perubahan)
4. ✅ Build production assets (`npm run build`)
5. ✅ Verifikasi build berhasil (CSS & JS exist)
6. ✅ Stage semua perubahan (`git add .`)
7. ✅ Commit dengan message yang Anda berikan
8. ✅ Push ke GitHub (`git push origin main`)
9. ✅ Tampilkan summary dan next steps

#### **Output Script:**

```bash
$ ./deploy.sh "feat: add new feature"

[INFO] Starting pre-deployment checks...
[INFO] Pulling latest changes from origin...
[INFO] Checking dependencies...
[INFO] Building production assets...
[INFO] Running: npm run build
✓ built in 3.21s
[INFO] Build successful: 1 CSS file(s), 1 JS file(s)
[INFO] Staging changes...
[INFO] Committing changes...
[INFO] Pushing to GitHub (origin main)...

============================================================
[INFO] Deployment initiated successfully!
============================================================

[INFO] Next steps:
  1. Hostinger will auto-deploy from GitHub
  2. Wait ~1-2 minutes for deployment to complete
  3. Visit: https://aw-top.com
  4. Test critical features

[INFO] Post-deploy commands (SSH to Hostinger):
  php artisan config:cache
  php artisan route:cache
  tail -f storage/logs/laravel.log

[INFO] Done! 🚀
```

---

## 📄 Lisensi

Proyek ini dirilis di bawah naungan lisensi [MIT License](LICENSE).
