<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$conn->query("DELETE FROM pelanggan WHERE id_pelanggan='$id'");

// Catat log
$nama_user = $_SESSION['username'];
$role = $_SESSION['role'];
$aktivitas = "Menghapus data pelanggan dengan ID $id";
$waktu = date('Y-m-d H:i:s');

$conn->query("INSERT INTO log_aktivitas (nama_user, role, aktivitas, waktu)
              VALUES ('$nama_user', '$role', '$aktivitas', '$waktu')");

header("Location: data_pelanggan.php");
exit;
?>
