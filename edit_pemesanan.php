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

if (!$pemesanan || $pemesanan['status'] != 'pending') {
    die("Pesanan tidak ditemukan atau tidak bisa diedit.");
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jumlah   = (int)$_POST['jumlah'];
    $tipe     = $_POST['tipe_sewa'];
    $durasi   = (int)$_POST['durasi'];
    $tanggal  = $_POST['tanggal_sewa'];
    $catatan  = $_POST['catatan'];

    // Ambil harga barang
    $barang = $conn->query("SELECT harga, stok FROM barang WHERE nama_barang='{$pemesanan['nama_barang']}'")->fetch_assoc();

    if ($barang && $barang['stok'] + $pemesanan['jumlah'] >= $jumlah) {
        // Kembalikan stok lama
        $conn->query("UPDATE barang SET stok = stok + {$pemesanan['jumlah']} WHERE nama_barang='{$pemesanan['nama_barang']}'");

        // Hitung harga baru
        if ($tipe == 'jam') {
            $total_harga = $barang['harga'] * $jumlah * $durasi;
        } else {
            $total_harga = ($barang['harga'] * 24) * $jumlah * $durasi;
        }

        // Update pemesanan
        $conn->query("UPDATE pemesanan 
            SET jumlah=$jumlah, tipe_sewa='$tipe', durasi_jam=$durasi, tanggal_sewa='$tanggal', catatan='$catatan', total_harga=$total_harga
            WHERE id=$id AND username='$username'");

        // Kurangi stok baru
        $conn->query("UPDATE barang SET stok = stok - $jumlah WHERE nama_barang='{$pemesanan['nama_barang']}'");

        header("Location: riwayat_pemesanan.php");
        exit;
    } else {
        $error = "Stok tidak mencukupi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Edit Pemesanan</h3>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" value="<?= $pemesanan['nama_barang']; ?>" disabled>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $pemesanan['jumlah']; ?>" min="1" required>
        </div>
        <div class="mb-3">
            <label>Tipe Sewa</label>
            <select name="tipe_sewa" class="form-select" required>
                <option value="jam" <?= $pemesanan['tipe_sewa']=='jam'?'selected':''; ?>>Per Jam</option>
                <option value="hari" <?= $pemesanan['tipe_sewa']=='hari'?'selected':''; ?>>Per Hari</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Durasi</label>
            <input type="number" name="durasi" class="form-control" value="<?= $pemesanan['durasi_jam']; ?>" min="1" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Sewa</label>
            <input type="date" name="tanggal_sewa" class="form-control" value="<?= $pemesanan['tanggal_sewa']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control"><?= $pemesanan['catatan']; ?></textarea>
        </div>
        <button class="btn btn-success">Simpan Perubahan</button>
        <a href="riwayat_pemesanan.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
