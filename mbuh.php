<?php
include 'koneksi.php';

// Proses simpan data saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kontak = $_POST['kontak'];
    $catatan = $_POST['catatan'];

    $sql = "INSERT INTO pelanggan (nama, kontak, catatan) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama, $kontak, $catatan);

    if ($stmt->execute()) {
        header("Location: data_pelanggan.php?status=sukses");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h3>Tambah Pelanggan</h3>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kontak</label>
        <input type="text" name="kontak" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Catatan</label>
        <textarea name="catatan" class="form-control"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="data_pelanggan.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>
