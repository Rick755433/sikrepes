<?php
include 'koneksi.php';

$id = (int) $_GET['id'];
$data = $conn->query("SELECT * FROM restock WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_barang'];
    $jumlah_baru = (int) $_POST['jumlah'];
    $harga = (int) $_POST['harga'];

    // Jumlah lama dari data sebelumnya
    $jumlah_lama = (int) $data['jumlah'];
    $selisih = $jumlah_baru - $jumlah_lama;

    // Update tabel restock
    $conn->query("UPDATE restock SET nama_barang='$nama', jumlah=$jumlah_baru, harga=$harga WHERE id=$id");

    // Update stok di barang berdasarkan selisih jumlah
    $cek_barang = $conn->query("SELECT id FROM barang WHERE nama_barang='$nama'")->fetch_assoc();
    if ($cek_barang) {
        $conn->query("UPDATE barang SET stok=stok+$selisih, harga=$harga WHERE id={$cek_barang['id']}");
    }

    header("Location: restock.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Restock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Restock</h3>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <input name="nama_barang" class="form-control" value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
        </div>
        <div class="col-md-3">
            <input name="jumlah" type="number" class="form-control" value="<?= $data['jumlah']; ?>" required>
        </div>
        <div class="col-md-3">
            <input name="harga" type="number" class="form-control" value="<?= $data['harga']; ?>" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
