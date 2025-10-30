-- Database: inventaris_smk_hidayah
CREATE DATABASE IF NOT EXISTS inventaris_smk_hidayah;
USE inventaris_smk_hidayah;
-- table users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL,
  nama VARCHAR(100)
);
-- table kategori
CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);
-- table barang
CREATE TABLE IF NOT EXISTS barang (
  id_barang INT AUTO_INCREMENT PRIMARY KEY,
  nama_barang VARCHAR(200) NOT NULL,
  id_kategori INT,
  jumlah INT DEFAULT 0,
  kondisi VARCHAR(50),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);
-- table peminjaman
CREATE TABLE IF NOT EXISTS peminjaman (
  id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
  id_barang INT,
  nama_peminjam VARCHAR(200),
  tanggal_pinjam DATE,
  tanggal_kembali DATE DEFAULT NULL,
  status VARCHAR(50),
  FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE SET NULL
);
-- sample data
INSERT INTO users (username, password, role, nama) VALUES
('admin','admin123','admin','Administrator'),
('petugas','petugas123','petugas','Petugas Inventaris');
INSERT INTO kategori (nama_kategori) VALUES ('Elektronik'),('Meubelair'),('Alat Praktik');
INSERT INTO barang (nama_barang,id_kategori,jumlah,kondisi) VALUES
('Laptop Lenovo',1,10,'Baik'),
('Meja Belajar',2,25,'Baik'),
('Kursi Lipat',2,40,'Baik');
