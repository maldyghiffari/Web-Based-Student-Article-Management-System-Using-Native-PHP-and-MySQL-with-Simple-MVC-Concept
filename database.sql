CREATE DATABASE IF NOT EXISTS db_uas_web2 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_uas_web2;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password) VALUES
('admin', '12345')
ON DUPLICATE KEY UPDATE password = VALUES(password);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, penulis, kategori, tanggal, isi) VALUES
('Panduan Dasar PHP', 'Admin', 'Pemrograman', '2026-05-19', 'Artikel ini menjelaskan dasar-dasar PHP Native untuk membuat aplikasi web.'),
('Membangun CRUD dengan OOP', 'Mahasiswa', 'Web', '2026-05-18', 'Contoh implementasi CRUD menggunakan konsep OOP dan PDO MySQL.')
;
