# Aplikasi Perpustakaan Sederhana

Project ini mengikuti struktur direktori pada panduan tugas:
- `assets/css/style.css` untuk CSS.
- `assets/uploads/` untuk gambar sampul buku.
- `config/koneksi.php` untuk koneksi database.
- `auth/` untuk login, register, dan logout.
- `pages/` untuk dashboard dan pengelolaan data.
- `database.sql` untuk ekspor database.
- `index.php` sebagai halaman utama.

## Teknologi
HTML5 semantik, CSS3 Native (Flexbox/Grid dan media query), PHP Native, MySQL, dan PDO.

## Fitur
- Register, login, logout menggunakan session.
- Password memakai `password_hash()` dan `password_verify()`.
- CRUD buku dan anggota.
- Pencarian buku dan filter kategori.
- Upload sampul buku JPG/PNG/WEBP maksimal 2 MB.
- Transaksi peminjaman dan pengembalian buku.
- Relasi tabel buku, anggota, dan peminjaman.
- Prepared Statements untuk query input dan `htmlspecialchars()` untuk mencegah XSS.

## Instalasi XAMPP
1. Ekstrak folder `project-web` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`.
4. Impor file `database.sql`.
5. Jika password MySQL berbeda, ubah pengaturan pada `config/koneksi.php`.
6. Buka `http://localhost/project-web/`.

Akun demo:
- Username: `admin`
- Password: `admin123`

## Struktur direktori
```text
project-web/
├── assets/
│   ├── css/style.css
│   └── uploads/
├── config/
│   └── koneksi.php
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── pages/
│   ├── dashboard.php
│   ├── buku.php
│   ├── tambah.php
│   ├── edit.php
│   ├── hapus.php
│   ├── anggota.php
│   ├── tambah_anggota.php
│   ├── edit_anggota.php
│   ├── hapus_anggota.php
│   └── peminjaman.php
├── database.sql
└── index.php
```
