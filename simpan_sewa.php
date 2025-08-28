<?php
include 'koneksi.php';
$id_pelanggan = $_POST['id_pelanggan'];
$id_ps = $_POST['id_ps'];
$waktu_mulai = $_POST['waktu_mulai'];
$durasi_jam = $_POST['durasi_jam'];
$tarif_per_jam = $_POST['tarif_per_jam'];
$total = $durasi_jam * $tarif_per_jam;
$conn->query("INSERT INTO penyewaan (id_pelanggan, id_ps, waktu_mulai, durasi_jam, tarif_per_jam, total_biaya, dibayar) 
VALUES ($id_pelanggan, $id_ps, '$waktu_mulai', $durasi_jam, $tarif_per_jam, $total, $total)");
$conn->query("UPDATE ps_unit SET status='dipakai' WHERE id_ps=$id_ps");
$conn->query("INSERT INTO pemasukan (tanggal, kategori, jumlah, keterangan) VALUES (CURDATE(), 'Sewa PS', $total, 'Pelanggan ID $id_pelanggan')");
header("Location: penyewaan.php");
?>