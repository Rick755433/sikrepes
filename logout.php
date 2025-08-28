<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['username'])) {
    $nama_user = $_SESSION['username'];
    $role = $_SESSION['role'];
    $aktivitas = "Logout dari sistem";
    $waktu = date('Y-m-d H:i:s');

    $conn->query("INSERT INTO log_aktivitas (nama_user, role, aktivitas, waktu)
                  VALUES ('$nama_user', '$role', '$aktivitas', '$waktu')");
}

session_destroy();
header("Location: index.php");
exit;
?>
