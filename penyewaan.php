<?php
include 'koneksi.php';
$pelanggan = $conn->query("SELECT * FROM pelanggan");
$ps = $conn->query("SELECT * FROM ps_unit WHERE status='tersedia'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Penyewaan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h3 class="mb-4">Transaksi Penyewaan</h3>
    <form method="post" action="simpan_sewa.php" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Pelanggan</label>
        <select name="id_pelanggan" class="form-select">
          <?php while($p = $pelanggan->fetch_assoc()) echo "<option value='{$p['id_pelanggan']}'>{$p['nama']}</option>"; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Unit PS</label>
        <select name="id_ps" class="form-select">
          <?php while($s = $ps->fetch_assoc()) echo "<option value='{$s['id_ps']}'>{$s['nama_unit']}</option>"; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Waktu Mulai</label>
        <input type="datetime-local" name="waktu_mulai" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">Durasi (jam)</label>
        <input type="number" step="0.1" name="durasi_jam" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">Tarif / jam</label>
        <input type="number" name="tarif_per_jam" class="form-control">
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-success w-100">Simpan Transaksi</button>
      </div>
    </form>
  </div>
</body>
</html>