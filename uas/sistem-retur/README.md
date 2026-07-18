# Sistem Informasi Retur Berbasis Web

Sistem Informasi Retur Berbasis Web merupakan aplikasi yang digunakan untuk mengelola proses retur barang. Aplikasi ini dibangun menggunakan Laravel sebagai framework backend dan MongoDB sebagai database.

---

# Teknologi yang Digunakan

## Backend
- PHP
- Laravel 13
- Composer

## Frontend
- Vite
- Bootstrap 5
- Bootstrap Icons
- Tailwind CSS 4
- Node.js

## Database
- MongoDB

---

# Spesifikasi Software

Proyek ini dikembangkan menggunakan spesifikasi berikut.

| Software | Versi |
|----------|--------|
| Sistem Operasi | Windows 10 64-bit |
| PHP | 8.3.30 |
| Laravel | 13 |
| Composer | 2.9.7 |
| Node.js | 22.15.1 |
| npm | 10.9.2 |
| MongoDB Community Server | 8.0.26 |
| MongoDB Shell (mongosh) | 2.9.2 |
| Visual Studio Code | 1.129.0 |
| Git | 2.48.1 |

Versi lain yang kompatibel umumnya tetap dapat digunakan.

---

# Cara Menjalankan Proyek

## 1. Clone Repository

```bash
git clone https://github.com/yolizaerwanda/projek1_tk.git
```

Masuk ke folder proyek.

```bash
cd projek1_tk\uas\sistem-retur
```

---

## 2. Install Dependency

Install seluruh dependency backend dan frontend.

```bash
composer install
```

```bash
npm install
```

> **Catatan**
>
> Package Laravel MongoDB akan otomatis terpasang melalui `composer install` karena sudah tercantum pada file `composer.json`. Tidak perlu menjalankan `composer require` lagi.

---

## 3. Konfigurasi Environment

Salin file environment.

Windows

```bash
copy .env.example .env
```

Linux / macOS

```bash
cp .env.example .env
```

---

## 4. Konfigurasi Database MongoDB

Sesuaikan konfigurasi database pada file `.env` mengikuti konfigurasi yang terdapat pada `config/database.php`.

Contoh konfigurasi:

```env
DB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=sistem-retur
DB_USERNAME=
DB_PASSWORD=
DB_AUTHENTICATION_DATABASE=admin
```

Apabila ingin menggunakan nama database yang berbeda, cukup ubah nilai pada:

```env
DB_DATABASE=nama_database
```

dan

```database.php
'database' => env('DB_DATABASE', 'nama_database'),
```

Pastikan MongoDB Server telah berjalan sebelum menjalankan aplikasi.

---

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

## 6. Membuat Symbolic Link Storage

```bash
php artisan storage:link
```

Perintah ini diperlukan agar file gambar yang diunggah dapat diakses melalui browser.

---

## 7. Menambahkan Data Awal (Seeder)

Setelah konfigurasi database selesai, jalankan perintah berikut untuk mengisi data awal ke MongoDB.

```bash
php artisan db:seed
```

Perintah tersebut akan membuat data awal yang dibutuhkan oleh aplikasi, seperti akun pengguna.

> **Catatan**
>
> Jika proses seeding mengalami error, pastikan:
> - MongoDB Server sudah berjalan.
> - Konfigurasi database pada file `.env` sudah sesuai.
> - Nama database sudah benar.
> - Package `mongodb/laravel` telah terpasang melalui Composer.

---

## 8. Menjalankan Aplikasi

Jalankan server Laravel.

```bash
php artisan serve
```

Jalankan Vite.

```bash
npm run dev
```

Secara default aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

---

# Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   └── Middleware/
├── Models/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
vendor/
```

---

# Folder Penting

| Folder | Fungsi |
|---------|--------|
| app/Http/Controllers | Logika aplikasi |
| app/Models | Model MongoDB |
| resources/views | Tampilan Blade |
| routes | Routing aplikasi |
| database | Migration, Factory, Seeder |
| public | Asset publik |
| storage | Penyimpanan file upload dan log |
| config | Konfigurasi aplikasi |

---

# Perintah Laravel yang Sering Digunakan

Membersihkan seluruh cache.

```bash
php artisan optimize:clear
```

Membersihkan cache konfigurasi.

```bash
php artisan config:clear
```

Membersihkan cache route.

```bash
php artisan route:clear
```

Membersihkan cache aplikasi.

```bash
php artisan cache:clear
```

Melihat daftar route.

```bash
php artisan route:list
```

---

# Troubleshooting

### Composer Error

```bash
composer install
```

atau

```bash
composer update
```

---

### Dependency Frontend Belum Terpasang

```bash
npm install
```

---

### Application Key Belum Dibuat

```bash
php artisan key:generate
```

---

### Gambar Tidak Tampil

Pastikan telah menjalankan:

```bash
php artisan storage:link
```

---

### MongoDB Tidak Terhubung

Pastikan:

- MongoDB Server sedang berjalan.
- Konfigurasi `.env` sudah benar.
- Nama database sesuai.
- Port MongoDB sesuai (default 27017).

---

### CSS atau JavaScript Tidak Berjalan

Jalankan:

```bash
npm run dev
```

---

# Author

Yoliza Erwanda
