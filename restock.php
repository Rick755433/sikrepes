<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_barang'];
    $jumlah = (int) $_POST['jumlah'];
    $harga = (int) $_POST['harga'];
    $tgl = date('Y-m-d');

    $cek_barang = $conn->query("SELECT id FROM barang WHERE nama_barang = '$nama'")->fetch_assoc();

    if ($cek_barang) {
        $conn->query("UPDATE barang SET stok = stok + $jumlah, harga = $harga WHERE id = {$cek_barang['id']}");
    } else {
        $conn->query("INSERT INTO barang (nama_barang, stok, harga) VALUES ('$nama', $jumlah, $harga)");
    }

    $conn->query("INSERT INTO restock (nama_barang, jumlah, harga, tanggal) VALUES ('$nama', $jumlah, $harga, '$tgl')");
}

$data = $conn->query("SELECT * FROM restock ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Restock Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            padding: 3rem 0;
        }
        .container {
            max-width: 900px;
            background-color: #fff;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        h3 {
            font-weight: 600;
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-container {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .form-control {
            border-radius: 8px;
            border-color: #ced4da;
            transition: border-color 0.3s ease-in-out;
        }
        .form-control:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25);
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease-in-out, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }
        .table {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }
        .table thead tr {
            background-color: #6c757d;
            color: white;
        }
        .table thead th {
            border-color: #6c757d;
            font-weight: 600;
            vertical-align: middle;
        }
        .table tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }
        .table tbody td {
            vertical-align: middle;
        }
        .btn-sm {
            border-radius: 5px;
            font-size: 0.875rem;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-warning, .btn-danger {
            transition: transform 0.2s ease-in-out;
        }
        .btn-warning:hover, .btn-danger:hover {
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<div class="container">
    <h3 class="mb-4">Restock Barang <span class="text-primary">📦</span></h3>
    <div class="form-container">
        <form method="post" class="row g-3">
            <div class="col-md-4">
                <input name="nama_barang" class="form-control" placeholder="Nama Barang" required>
            </div>
            <div class="col-md-3">
                <input name="jumlah" type="number" class="form-control" placeholder="Jumlah" required>
            </div>
            <div class="col-md-3">
                <input name="harga" type="number" class="form-control" placeholder="Harga" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($r = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['nama_barang']; ?></td>
                    <td><?= $r['jumlah']; ?></td>
                    <td>Rp <?= number_format($r['harga']); ?></td>
                    <td><?= $r['tanggal']; ?></td>
                    <td>
                        <a href="edit_restock.php?id=<?= $r['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus_restock.php?id=<?= $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>