-- =========================================================================
-- Berkas: database.sql
-- Peran: Inisialisasi basis data MySQL untuk website e-commerce MVC PHP
-- =========================================================================

CREATE DATABASE IF NOT EXISTS db_ecommerce;
USE db_ecommerce;

-- 1. TABEL ADMIN
-- Menyimpan data login administrator sistem
CREATE TABLE IF NOT EXISTS admin (
    idAdmin INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. TABEL PENJUAL
-- Menyimpan data profil penjual beserta status verifikasinya oleh admin
CREATE TABLE IF NOT EXISTS penjual (
    idPenjual INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    noHp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    statusVerifikasi ENUM('pending', 'verified', 'rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. TABEL PEMBELI
-- Menyimpan data profil pembeli untuk proses checkout
CREATE TABLE IF NOT EXISTS pembeli (
    idPembeli INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    noHp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. TABEL KATEGORI
-- Menyimpan kategori produk (dikelola oleh admin)
CREATE TABLE IF NOT EXISTS kategori (
    idKategori INT AUTO_INCREMENT PRIMARY KEY,
    namaKategori VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. TABEL BARANG
-- Menyimpan produk yang dijual oleh penjual, terhubung dengan kategori
CREATE TABLE IF NOT EXISTS barang (
    idBarang INT AUTO_INCREMENT PRIMARY KEY,
    idPenjual INT NOT NULL,
    idKategori INT NOT NULL,
    namaBarang VARCHAR(200) NOT NULL,
    harga DECIMAL(12, 2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255) NOT NULL,
    FOREIGN KEY (idPenjual) REFERENCES penjual(idPenjual) ON DELETE CASCADE,
    FOREIGN KEY (idKategori) REFERENCES kategori(idKategori) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. TABEL TRANSAKSI
-- Menyimpan informasi utama transaksi pembelian
CREATE TABLE IF NOT EXISTS transaksi (
    idTransaksi INT AUTO_INCREMENT PRIMARY KEY,
    idPembeli INT NOT NULL,
    tglTransaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
    metodePembayaran ENUM('Transfer', 'COD') NOT NULL,
    status ENUM('Pending', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
    totalHarga DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (idPembeli) REFERENCES pembeli(idPembeli) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. TABEL DETAIL TRANSAKSI
-- Menyimpan rincian produk yang dibeli dalam satu transaksi (untuk pencatatan harga historis)
CREATE TABLE IF NOT EXISTS detail_transaksi (
    idDetail INT AUTO_INCREMENT PRIMARY KEY,
    idTransaksi INT NOT NULL,
    idBarang INT NOT NULL,
    jumlah INT NOT NULL,
    hargaSatuan DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (idTransaksi) REFERENCES transaksi(idTransaksi) ON DELETE CASCADE,
    FOREIGN KEY (idBarang) REFERENCES barang(idBarang) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================================================
-- SEED DATA (DATA AWAL UNTUK PENGUJIAN)
-- Kata sandi default untuk akun uji coba:
-- 1. Admin   : Username = "Admin Toko", Password = "admin123"
-- 2. Penjual : Username = "penjual1" & "penjual2", Password = "penjual123"
-- 3. Pembeli : Username = "pembeli1", Password = "pembeli123"
-- Semua password disimpan dalam bentuk hash bcrypt (password_hash) demi keamanan.
-- =========================================================================

-- Data Admin (Username/Nama: Admin Toko, Password: admin123)
INSERT INTO admin (idAdmin, nama, password) VALUES 
(1, 'Admin Toko', '$2y$10$pM7uN0fnO5ehOPm/IjcYH.R01uBfUOQvpAA1QuOMdZmgAJuVSdDv6')
ON DUPLICATE KEY UPDATE idAdmin=idAdmin;

-- Data Penjual Terverifikasi (Username: penjual1, Password: penjual123)
INSERT INTO penjual (idPenjual, userName, password, noHp, alamat, statusVerifikasi) VALUES
(1, 'penjual1', '$2y$10$Ge5VqbprGGjMwHV1p/jlLeMHO7XoUbPePc5TwMW9K6xT.0/t4UAgO', '081234567890', 'Jl. Sukses Makmur No. 8, Bandung', 'verified'),
(2, 'penjual2', '$2y$10$Ge5VqbprGGjMwHV1p/jlLeMHO7XoUbPePc5TwMW9K6xT.0/t4UAgO', '082234567891', 'Jl. Maju Jaya No. 12, Surabaya', 'pending')
ON DUPLICATE KEY UPDATE idPenjual=idPenjual;

-- Data Pembeli (Username: pembeli1, Password: pembeli123)
INSERT INTO pembeli (idPembeli, userName, password, nama, noHp, alamat) VALUES
(1, 'pembeli1', '$2y$10$PDVCwCEmcC342irSHZZB3O5nmi9wP8E7w5Jl2kiKLWzDK3jrip20q', 'Budi Santoso', '089876543210', 'Jl. Damai Sejahtera No. 45, Jakarta')
ON DUPLICATE KEY UPDATE idPembeli=idPembeli;

-- Data Kategori Awal
INSERT INTO kategori (idKategori, namaKategori) VALUES
(1, 'Elektronik'),
(2, 'Pakaian & Fashion'),
(3, 'Buku & Alat Tulis'),
(4, 'Peralatan Rumah Tangga')
ON DUPLICATE KEY UPDATE idKategori=idKategori;

-- Data Barang Awal (Penjual 1)
INSERT INTO barang (idBarang, idPenjual, idKategori, namaBarang, harga, stok, deskripsi, foto) VALUES
(1, 1, 1, 'Mouse Wireless Premium', 150000.00, 25, 'Mouse wireless ergonomis dengan sensitivitas tinggi hingga 3200 DPI. Menggunakan baterai isi ulang dan koneksi 2.4GHz yang sangat stabil.', 'mouse_wireless.png'),
(2, 1, 2, 'Kaos Polos Cotton Combed 30s', 45000.00, 100, 'Kaos polos premium bahan 100% Cotton Combed 30s. Sangat adem, menyerap keringat, dan nyaman digunakan untuk aktivitas sehari-hari.', 'kaos_polos.png'),
(3, 1, 3, 'Buku Pemrograman PHP MVC untuk Pemula', 95000.00, 15, 'Buku panduan lengkap dan praktis bagi pemula untuk mempelajari arsitektur Model-View-Controller (MVC) menggunakan PHP murni.', 'buku_php_mvc.png')
ON DUPLICATE KEY UPDATE idBarang=idBarang;
