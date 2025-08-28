
-- Database lama yang diperbarui dengan struktur dan relasi lebih baik
CREATE DATABASE IF NOT EXISTS rental_ps;
USE rental_ps;

-- Gabungan admin dan pelanggan dengan role
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'pelanggan') NOT NULL
);

-- Tabel unit PlayStation
CREATE TABLE ps_unit (
  id_ps INT AUTO_INCREMENT PRIMARY KEY,
  nama_unit VARCHAR(100) NOT NULL,
  status ENUM('tersedia','dipakai') DEFAULT 'tersedia'
);

-- Tabel penyewaan dengan foreign key
CREATE TABLE penyewaan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  id_ps INT NOT NULL,
  waktu_mulai DATETIME,
  durasi_jam FLOAT,
  tarif_per_jam INT,
  total_biaya INT,
  dibayar INT,
  FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (id_ps) REFERENCES ps_unit(id_ps) ON DELETE CASCADE
);

-- Gabungan pemasukan dan pengeluaran ke dalam transaksi
CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  tanggal DATE,
  kategori VARCHAR(100),
  jenis ENUM('pemasukan', 'pengeluaran'),
  jumlah INT,
  keterangan TEXT,
  FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel restock
CREATE TABLE restock (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_barang VARCHAR(100),
  jumlah INT,
  tanggal DATE
);

-- Tabel notifikasi
CREATE TABLE notifikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesan TEXT,
  waktu DATETIME
);
