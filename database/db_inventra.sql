-- INVENTRA: struktur database dan data awal
-- Impor file ini satu kali lewat phpMyAdmin atau HeidiSQL.

CREATE DATABASE IF NOT EXISTS db_inventra
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_inventra;

-- 1. Tabel login
CREATE TABLE users (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username     VARCHAR(50)  NOT NULL,
    password     VARCHAR(255) NOT NULL,  -- hasil password_hash(), bukan password asli
    nama_lengkap VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- 2. Tabel master kategori
CREATE TABLE kategori (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nama_kategori VARCHAR(100)  NOT NULL,
    deskripsi     VARCHAR(1000) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB;

-- 3. Tabel master supplier
CREATE TABLE supplier (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nama_supplier VARCHAR(120)  NOT NULL,
    telepon       VARCHAR(25)   NULL,
    alamat        VARCHAR(1000) NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- 4. Tabel transaksi barang (dibuat terakhir karena merujuk ke kategori dan supplier)
CREATE TABLE barang (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    kode_barang VARCHAR(30)   NOT NULL,
    nama_barang VARCHAR(150)  NOT NULL,
    kategori_id INT UNSIGNED  NOT NULL,
    supplier_id INT UNSIGNED  NOT NULL,
    stok        INT UNSIGNED  NOT NULL DEFAULT 0,
    harga       DECIMAL(15,2) NOT NULL DEFAULT 0,
    harga_jual  DECIMAL(15,2) NOT NULL DEFAULT 0,
    gambar      VARCHAR(255)  NULL,  -- hanya nama file, gambarnya ada di uploads/barang/
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_barang_kode (kode_barang),
    CONSTRAINT chk_barang_harga CHECK (harga >= 0),
    CONSTRAINT chk_barang_harga_jual CHECK (harga_jual >= 0),
    CONSTRAINT fk_barang_kategori FOREIGN KEY (kategori_id) REFERENCES kategori (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_barang_supplier FOREIGN KEY (supplier_id) REFERENCES supplier (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Akun awal untuk pengujian: username admin, password admin123
INSERT INTO users (username, password, nama_lengkap) VALUES
('admin', '$2y$10$30FuaxzxKCo.Xd4aYbWm2.HMLQVftbiP66LyMZ279F1ZJJ/2jXLIW', 'Administrator');