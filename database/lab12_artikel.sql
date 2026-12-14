-- Praktikum 12: Integrasi API, Autentikasi, dan Hak Akses
-- Jalankan di phpMyAdmin (tab SQL) atau import file ini.

CREATE DATABASE IF NOT EXISTS lab12_artikel
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE lab12_artikel;

-- Tabel artikel (salinan struktur Praktikum 10)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    status ENUM('Draft','Publikasi') NOT NULL DEFAULT 'Draft',
    isi TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel users untuk autentikasi
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun admin awal  (email: admin@example.com | password: admin123)
-- Segera ganti password lewat menu Profil setelah login pertama.
INSERT INTO users (nama, email, password_hash, role)
VALUES ('Administrator', 'admin@example.com', '$2y$10$2qhkrwk.75iGzuRb16SPBOvFvLxN/kiYlpRiU2ZKIf.NY3dEdy23C', 'admin')
ON DUPLICATE KEY UPDATE email = email;
