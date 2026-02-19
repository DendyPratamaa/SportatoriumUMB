CREATE DATABASE db_sportatorium;
USE db_sportatorium;

-- Tabel Admin
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255) -- Gunakan MD5 atau password_hash di produksi
);

-- Masukkan akun admin default (User: admin, Pass: admin123)
INSERT INTO admins (username, password) VALUES ('admin', '0192023a7bbd73250516f069df18b500');

-- Tabel Pengajuan
CREATE TABLE pengajuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_peminjam VARCHAR(100),
    organisasi VARCHAR(100),
    no_wa VARCHAR(20),
    tanggal_pinjam DATE,
    keperluan TEXT,
    status ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);