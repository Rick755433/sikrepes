-- Struktur Tabel untuk rental_ps
CREATE DATABASE IF NOT EXISTS rental_ps;
USE rental_ps;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
);

CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  kontak VARCHAR(100),
  catatan TEXT
);

CREATE TABLE ps_unit (
  id_ps INT AUTO_INCREMENT PRIMARY KEY,
  nama_unit VARCHAR(100),
  status ENUM('tersedia','dipakai') DEFAULT 'tersedia'
);

CREATE TABLE penyewaan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT,
  id_ps INT,
  waktu_mulai DATETIME,
  durasi_jam FLOAT,
  tarif_per_jam INT,
  total_biaya INT,
  dibayar INT
);

CREATE TABLE pemasukan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE,
  kategori VARCHAR(100),
  jumlah INT,
  keterangan TEXT
);

CREATE TABLE pengeluaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE,
  kategori VARCHAR(100),
  jumlah INT,
  keterangan TEXT
);

CREATE TABLE IF NOT EXISTS restock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_barang VARCHAR(100),
  jumlah INT,
  tanggal DATE
);

CREATE TABLE IF NOT EXISTS notifikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesan TEXT,
  waktu DATETIME
);
