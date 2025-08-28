<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil data pemesanan milik user
$data = $conn->query("
    SELECT p.id, p.nama_barang, p.jumlah, p.tipe_sewa, p.durasi_jam, 
           p.tanggal_sewa, p.total_harga, p.status, p.tanggal_pesan
    FROM pemesanan p
    WHERE p.username = '$username'
    ORDER BY p.tanggal_pesan DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Riwayat Pemesanan</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tipe Sewa</th>
                <th>Durasi</th>
                <th>Tanggal Sewa</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($data->num_rows > 0): ?>
            <?php while ($r = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['id']; ?></td>
                    <td><?= $r['nama_barang']; ?></td>
                    <td><?= $r['jumlah']; ?></td>
                    <td><?= ucfirst($r['tipe_sewa']); ?></td>
                    <td><?= $r['durasi_jam']; ?> <?= $r['tipe_sewa']=='jam'?'Jam':'Hari'; ?></td>
                    <td><?= $r['tanggal_sewa']; ?></td>
                    <td>Rp<?= number_format($r['total_harga'],0,',','.'); ?></td>
                    <td>
                        <?php
                            if ($r['status'] == 'pending') echo '<span class="badge bg-warning">Pending</span>';
                            elseif ($r['status'] == 'disetujui') echo '<span class="badge bg-success">Disetujui</span>';
                            elseif ($r['status'] == 'ditolak') echo '<span class="badge bg-danger">Ditolak</span>';
                            else echo '<span class="badge bg-secondary">Dibatalkan</span>';
                        ?>
                    </td>
                    <td>
                        <?php if ($r['status'] == 'pending'): ?>
                            <a href="edit_pemesanan.php?id=<?= $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="batal_pemesanan.php?id=<?= $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin batalkan pesanan?')">Batalkan</a>
                        <?php else: ?>
                            <em>-</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9" class="text-center">Belum ada pemesanan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
