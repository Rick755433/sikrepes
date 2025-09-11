<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cek user
$query = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");
$user = $query->fetch_assoc();

if ($user) {
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $user['role'];

    // Catat aktivitas login
    $nama_user = $user['username'];
    $role = $user['role'];
    $aktivitas = "Login ke sistem";
    $waktu = date('Y-m-d H:i:s');

    $conn->query("INSERT INTO log_aktivitas (nama_user, role, aktivitas, waktu)
                  VALUES ('$nama_user', '$role', '$aktivitas', '$waktu')");

    header("Location: index.php");
    exit;
} else {
    echo "Login gagal!";
}
?>
