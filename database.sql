-- Database schema for Sistem Helpdesk IT Kampus
DROP DATABASE IF EXISTS sks1_db;
CREATE DATABASE sks1_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sks1_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','teknisi','user') NOT NULL DEFAULT 'user',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    permissions TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE locations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tickets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    location_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    technician_id INT UNSIGNED NULL,
    description TEXT NOT NULL,
    attachment VARCHAR(255) NULL,
    status ENUM('Baru','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Baru',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE RESTRICT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (technician_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ticket_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    note TEXT NOT NULL,
    status ENUM('Baru','Diproses','Selesai','Ditolak') NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, email, password, role, status, permissions) VALUES
('Admin Kampus', 'admin@kampus.id', 'admin123', 'admin', 'active', '["dashboard","buat_tiket","semua_tiket","tiket_saya","detail_tiket","master_user","master_teknisi","master_lokasi","master_kategori","laporan"]'),
('Teknisi Jaringan', 'tek1@kampus.id', 'teknisi123', 'teknisi', 'active', '["dashboard","semua_tiket","detail_tiket"]'),
('Teknisi Desktop', 'tek2@kampus.id', 'teknisi123', 'teknisi', 'active', '["dashboard","semua_tiket","detail_tiket"]'),
('User Mahasiswa', 'user1@kampus.id', 'user123', 'user', 'active', '["dashboard","buat_tiket","tiket_saya","detail_tiket"]');

INSERT INTO categories (name, description) VALUES
('Jaringan', 'Masalah koneksi internet, WiFi, dan LAN'),
('Perangkat Keras', 'Masalah hardware komputer, printer, scanner'),
('Perangkat Lunak', 'Masalah software, aplikasi, dan sistem operasi'),
('Akun dan Password', 'Masalah login, email, dan hak akses');

INSERT INTO locations (name, description) VALUES
('Gedung A - Lab Komputer', 'Laboratorium komputer di Gedung A'),
('Gedung B - Ruang Dosen', 'Ruang kerja dosen di Gedung B'),
('Gedung C - Perpustakaan', 'Area layanan IT perpustakaan'),
('Asrama Mahasiswa', 'Layanan IT untuk asrama mahasiswa');

INSERT INTO tickets (title, category_id, location_id, user_id, technician_id, description, attachment, status)
VALUES
('WiFi tidak bisa terhubung', 1, 1, 4, 2, 'Saya tidak dapat tersambung ke jaringan WiFi kampus di laboratorium.', NULL, 'Baru'),
('Printer di ruang kelas macet', 2, 2, 4, 3, 'Printer di ruang kelas tidak dapat mencetak dokumen.', NULL, 'Diproses');

INSERT INTO ticket_logs (ticket_id, user_id, note, status) VALUES
(1, 2, 'Sedang memeriksa koneksi access point dan konfigurasi.', 'Diproses'),
(2, 3, 'Ganti cartridge dan tes cetak, sementara masalah diatasi.', 'Diproses');
