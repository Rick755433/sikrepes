<?php
include 'koneksi.php';

$id = $_GET['id'];

// Ambil data sebelum hapus
$data = $conn->query("SELECT * FROM restock WHERE id=$id")->fetch_assoc();

if ($data) {
    // Kurangi stok di barang
    $conn->query("UPDATE barang SET stok=stok-{$data['jumlah']} WHERE nama_barang='{$data['nama_barang']}'");

    // Hapus dari restock
    $conn->query("DELETE FROM restock WHERE id=$id");
}

header("Location: restock.php");
exit;
