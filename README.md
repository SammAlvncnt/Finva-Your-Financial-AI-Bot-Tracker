<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Finva — Aplikasi Web Pencatatan Keuangan AI (Laravel PHP + MySQL)

Aplikasi web **Finva** berbasis **Laravel PHP** yang terintegrasi dengan **MySQL (XAMPP / phpMyAdmin)**, **Laravel Socialite (Google OAuth)**, dan **Bot Telegram**.

Fitur utama aplikasi:
- **Landing Page** (Hero, Platform Features, How it Works, Benefits, dan Pricing).
- **Autentikasi User** (Sign Up & Sign In dengan Email/Password serta **Continue with Google** via Laravel Socialite).
- **Halaman Workspace** untuk menyimpan **Telegram User ID**, **Link Google Spreadsheet**, **Direct Link ke Bot Telegram**, dan **Preview Link Spreadsheet**.
- **Endpoint API Bot Telegram** (`/api/bot/login` dan `/api/workspace/telegram/by-id/{telegramUserId}`).

---

## 1. Prasyarat Software

Sebelum menjalankan project ini, pastikan perangkat (laptop/PC) sudah ter-install software berikut:

1. **XAMPP** (PHP 8.2+ & MySQL / phpMyAdmin) — [https://www.apachefriends.org](https://www.apachefriends.org)
2. **Composer** (Package Manager PHP) — [https://getcomposer.org](https://getcomposer.org)
3. **Git** — [https://git-scm.com](https://git-scm.com)
4. **VS Code** atau code editor lainnya (opsional).

Cek lewat Terminal / CMD untuk memastikan PHP, Composer, dan Git sudah siap:

```bash
php -v
composer -v
git --version
```

---

## 2. Mengakses & Mengunduh Kode dari GitHub

### Cara 1 — Menggunakan Git Clone (Direkomendasikan)
Buka CMD / Terminal di folder tujuan (misalnya `C:\xampp\htdocs` atau `D:\Projects`), lalu jalankan:

```bash
git clone <URL_REPOSITORY_GITHUB>
cd <NAMA_FOLDER_PROJECT>
```

### Cara 2 — Download ZIP
1. Buka halaman repository GitHub ini.
2. Klik tombol **Code** (hijau) → pilih **Download ZIP**.
3. Ekstrak file `.zip` tersebut, lalu buka foldernya di **VS Code** dan buka Terminal (`Ctrl + ~`).

---

## 3. Install Dependencies Framework Laravel

Folder `vendor/` tidak ikut di-upload ke GitHub (diabaikan oleh `.gitignore`), sehingga wajib di-install terlebih dahulu di perangkat masing-masing dengan menjalankan:

```bash
composer install
```

Tunggu hingga seluruh library Laravel dan **Laravel Socialite** selesai terunduh.

---

## 4. Setup File `.env` & Application Key

File `.env` bersifat lokal dan tidak ikut tersimpan di GitHub. Buat file `.env` dari template `.env.example`:

**Windows (CMD):**
```cmd
copy .env.example .env
```

**Mac / Linux / Git Bash:**
```bash
cp .env.example .env
```

Lalu generate `APP_KEY` Laravel dengan command:

```bash
php artisan key:generate
```

Setelah itu, buka file **`.env`** di code editor dan sesuaikan pengaturannya:

```env
APP_NAME=Finva
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Konfigurasi Database MySQL XAMPP
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finva_db
DB_USERNAME=root
DB_PASSWORD=

# Opsional: Konfigurasi Login Google (Laravel Socialite)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback

# Konfigurasi Bot Telegram
TELEGRAM_BOT_USERNAME=FinvaBot
TELEGRAM_WEBHOOK_SECRET=
```

> **Catatan Google OAuth:** Jika ingin mengaktifkan tombol *"Continue with Google"*, isi `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` dari Google Cloud Console serta daftarkan `http://127.0.0.1:8000/auth/google/callback` di bagian *Authorized redirect URIs*.

---

## 5. Setup Database MySQL (XAMPP & phpMyAdmin)

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
2. Buka browser dan kunjungi **`http://localhost/phpmyadmin`**.
3. Klik **New** di sidebar kiri → masukkan nama database **`finva_db`** → klik **Create**.
4. Kembali ke terminal di folder project, lalu jalankan migrasi tabel Laravel:

```bash
php artisan migrate
```

Jika berhasil, tabel `users`, `workspaces`, dan tabel bawaan Laravel akan otomatis terbuat di dalam database `finva_db`.

---

## 6. Menjalankan Project Laravel

Jalankan server pengembangan Laravel dengan command:

```bash
php artisan serve
```

Jika muncul pesan:
```text
INFO  Server running on [http://127.0.0.1:8000].
```

Buka browser dan akses alamat berikut:
👉 **`http://127.0.0.1:8000`**

---

## 7. Command Penting Lainnya & Troubleshooting

- **Menghentikan server:** Tekan `Ctrl + C` di terminal.
- **Jika habis mengubah file `.env`:** Bersihkan cache konfigurasi lalu jalankan ulang server:
  ```bash
  php artisan config:clear
  php artisan serve
  ```
- **Error `Unknown database 'finva_db'`:** Pastikan nama database `finva_db` sudah dibuat di `http://localhost/phpmyadmin` dan service **MySQL** di XAMPP dalam status menyala (hijau).
- **Error `No application encryption key has been specified`:** Jalankan `php artisan key:generate`.
- **Error `Class "Laravel\Socialite\..." not found`:** Jalankan ulang `composer install`.
