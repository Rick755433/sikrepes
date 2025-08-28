<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = (int)$_GET['id'];
$username = $_SESSION['username'];

// Ambil data pemesanan
$pemesanan = $conn->query("SELECT * FROM pemesanan WHERE id=$id AND username='$username'")->fetch_assoc();

if ($pemesanan && $pemesanan['status'] == 'pending') {
    // Kembalikan stok
    $conn->query("UPDATE barang SET stok = stok + {$pemesanan['jumlah']} WHERE nama_barang='{$pemesanan['nama_barang']}'");

    // Update status pesanan
    $conn->query("UPDATE pemesanan SET status='dibatalkan' WHERE id=$id AND username='$username'");
}

header("Location: riwayat_pemesanan.php");
exit;
