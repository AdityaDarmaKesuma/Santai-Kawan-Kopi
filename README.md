<p align="center"><img src="public/images/logo.png" width="140" alt="Logo Santai Kawan Kopi"></p>

# Santai Kawan Kopi

Aplikasi manajemen stok bahan baku berbasis web untuk kedai kopi Santai Kawan Kopi. Dibangun dengan Laravel 13, Bootstrap 5, dan MySQL.

## Fitur

- Dashboard ringkasan stok, grafik 7 hari terakhir, dan daftar bahan baku yang perlu direstok
- Pencatatan barang masuk dan barang keluar, dengan stok yang diperbarui otomatis
- Status stok: Aman, Menipis, dan Habis
- Kelola bahan baku, kategori, dan pengguna
- Laporan stok per periode dalam format PDF dan Excel

| Peran | Akses |
|---|---|
| Owner | Semua fitur |
| Staf | Dashboard, barang masuk, barang keluar, dan profil |

## Kebutuhan

| Aplikasi | Versi |
|---|---|
| [XAMPP](https://www.apachefriends.org/) (PHP dan MySQL/MariaDB) | PHP 8.4.1 ke atas |
| [Composer](https://getcomposer.org/download/) | 2.x |
| [Node.js](https://nodejs.org/) | 22.13 ke atas |
| [Git](https://git-scm.com/downloads) | Versi terbaru |

Saat memasang Composer, pilih `C:\xampp\php\php.exe` sebagai PHP yang dipakai.

Cek hasil instalasi lewat **Command Prompt (CMD)**:

```bat
php -v
composer -V
node -v
git --version
```

## Instalasi (Windows)

### 1. Ambil project

```bat
cd C:\xampp\htdocs
git clone https://github.com/AdityaDarmaKesuma/Santai-Kawan-Kopi.git santai-kawan-kopi
cd santai-kawan-kopi
```

### 2. Pasang dependensi

```bat
composer install
npm install
npm run build
```

### 3. Buat database

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`.
3. Buat database baru bernama `db_santaikawankopi`.

### 4. Atur file `.env`

```bat
copy .env.example .env
notepad .env
```

Ubah bagian `DB_` menjadi seperti berikut, dan hapus tanda `#` di depannya:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_santaikawankopi
DB_USERNAME=root
DB_PASSWORD=
```

Simpan file tersebut, lalu buat kunci aplikasi:

```bat
php artisan key:generate
```

### 5. Isi database

Pilih salah satu cara.

**A. Mulai dari data kosong**

```bat
php artisan migrate --seed
```

Perintah ini membuat semua tabel dan dua akun awal:

| Peran | Email | Kata sandi |
|---|---|---|
| Owner | `owner@santaikawankopi.com` | `password123` |
| Staf | `staf@santaikawankopi.com` | `password123` |

> **Penting:** segera ganti kata sandi kedua akun ini setelah login pertama.

Tambahkan kategori terlebih dahulu sebelum menambahkan bahan baku.

**B. Memindahkan data dari laptop lain**

1. Di laptop lama, buka phpMyAdmin, pilih `db_santaikawankopi`, lalu klik **Export**.
2. Pindahkan file `.sql` ke laptop baru. Jangan unggah file ini ke GitHub karena berisi data akun.
3. Di laptop baru, pilih database `db_santaikawankopi` yang masih kosong, lalu klik **Import**.
4. Jangan jalankan `php artisan migrate --seed`. Login memakai akun dari laptop lama.

### 6. Jalankan aplikasi

```bat
php artisan serve
```

Buka `http://localhost:8000` dan biarkan jendela CMD tetap terbuka selama aplikasi dipakai.

## Pemakaian Sehari-hari

1. Nyalakan **MySQL** di XAMPP Control Panel.
2. Buka CMD, lalu jalankan:

```bat
cd C:\xampp\htdocs\santai-kawan-kopi
php artisan serve
```

Setiap laptop memakai database sendiri, sehingga data antar laptop tidak tersambung.

## Mengambil Pembaruan

```bat
git pull
composer install
npm install
npm run build
php artisan migrate
```

## Mengatasi Error

| Error | Solusi |
|---|---|
| `php is not recognized` | Tambahkan `C:\xampp\php` ke PATH Windows, lalu buka ulang CMD |
| `Your PHP version does not satisfy that requirement` | Pasang XAMPP dengan PHP 8.4.1 ke atas |
| `Vite manifest not found` | Jalankan `npm run build` |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate` |
| `Connection refused` | Nyalakan MySQL di XAMPP dan cek `DB_PORT` di `.env` |
| `npm.ps1 cannot be loaded` | Gunakan CMD, bukan PowerShell |

## Menjalankan Test

```bat
php artisan test
```

Test memakai database sementara di memori, sehingga data aplikasi tidak berubah.
