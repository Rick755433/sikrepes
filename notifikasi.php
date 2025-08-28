<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $pesan = $_POST['pesan'];
  $tgl = date('Y-m-d H:i:s');
  $conn->query("INSERT INTO notifikasi (pesan, waktu) VALUES ('$pesan', '$tgl')");
}
$data = $conn->query("SELECT * FROM notifikasi ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Notifikasi</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container mt-5">
  <h3 class="mb-4">Notifikasi</h3>
  <form method="post" class="input-group mb-4">
    <input name="pesan" class="form-control" placeholder="Tulis notifikasi..." required>
    <button class="btn btn-success">Kirim</button>
  </form>
  <ul class="list-group">
    <?php while ($n = $data->fetch_assoc()) {
      echo "<li class='list-group-item d-flex justify-content-between'><span>{$n['pesan']}</span><small>{$n['waktu']}</small></li>";
    } ?>
  </ul>
</div></body></html>