# Laravel CRUD Music

**Muhammad Sultan (240180100)**

Aplikasi web sederhana berbasis Laravel untuk mengelola data lagu favorit menggunakan fitur CRUD (Create, Read, Update, Delete).

---

## Deskripsi

Project ini dibuat untuk memenuhi tugas Pemrograman Web 2.
Aplikasi ini memungkinkan pengguna untuk:

* Menambahkan data lagu
* Melihat daftar lagu
* Mengedit data lagu
* Menghapus data lagu

---

## Fitur

* Create (Tambah Lagu)
* Read (Menampilkan Data Lagu)
* Update (Edit Lagu)
* Delete (Hapus Lagu)

---

## Teknologi yang Digunakan

* PHP (Laravel Framework)
* MySQL Database
* Blade Template Engine
* XAMPP (Local Server)

---

## Persyaratan Sistem

Sebelum menjalankan project, pastikan sudah terinstall:

* PHP >= 8.x
* Composer
* MySQL / XAMPP
* Git

---

## Prosedur Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO
```

---

### 2. Install Dependency

```bash
composer install
```

---

### 3. Copy File Environment

```bash
cp .env.example .env
```

---

### 4. Generate Application Key

```bash
php artisan key:generate
```

---

### 5. Konfigurasi Database

* Buat database baru di phpMyAdmin (contoh: laravel8)
* Edit file `.env`:

```env
DB_DATABASE=laravel8
DB_USERNAME=root
DB_PASSWORD=
```

---

### 6. Jalankan Migration

```bash
php artisan migrate
```

---

### 7. Menjalankan Server

```bash
php artisan serve
```

---

### 8. Akses Aplikasi

Buka browser dan akses:

http://127.0.0.1:8000/musics

---

## Struktur Project (Bagian Penting)

* `app/Models/Music.php` → Model untuk tabel musics
* `app/Http/Controllers/MusicController.php` → Controller CRUD
* `resources/views/music/` → Tampilan (Blade)
* `database/migrations/` → Struktur tabel database

---

## Author

Nama: Muhammad Sultan
NIM: 240180100
Kelas: A3
