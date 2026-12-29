CREATE DATABASE IF NOT EXISTS perpustakaan_sederhana CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_sederhana;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE buku (
 id INT AUTO_INCREMENT PRIMARY KEY,
 judul VARCHAR(180) NOT NULL,
 penulis VARCHAR(120) NOT NULL,
 isbn VARCHAR(40),
 kategori VARCHAR(80) NOT NULL,
 stok INT NOT NULL DEFAULT 0,
 gambar VARCHAR(255),
 dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE anggota (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kode_anggota VARCHAR(30) NOT NULL UNIQUE,
 nama VARCHAR(120) NOT NULL,
 email VARCHAR(120),
 telepon VARCHAR(30),
 alamat TEXT,
 dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE peminjaman (
 id INT AUTO_INCREMENT PRIMARY KEY,
 anggota_id INT NOT NULL,
 buku_id INT NOT NULL,
 tanggal_pinjam DATE NOT NULL,
 tanggal_kembali DATE NOT NULL,
 tanggal_dikembalikan DATE DEFAULT NULL,
 status ENUM('Dipinjam','Dikembalikan') NOT NULL DEFAULT 'Dipinjam',
 dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE RESTRICT,
 CONSTRAINT fk_peminjaman_buku FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE RESTRICT
);

-- Password akun demo: admin123
INSERT INTO users(nama,username,password) VALUES
('Administrator','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO buku(judul,penulis,isbn,kategori,stok) VALUES
('Laskar Pelangi','Andrea Hirata','9789793062792','Novel',5),
('Bumi','Tere Liye','9786020332956','Fiksi',3),
('Dasar Pemrograman Web','Abdul Kadir','9789792954389','Teknologi',4);

INSERT INTO anggota(kode_anggota,nama,email,telepon,alamat) VALUES
('AGT001','Nadia Putri','nadia@example.com','081234567890','Samarinda'),
('AGT002','Rizky Pratama','rizky@example.com','081298765432','Samarinda');
