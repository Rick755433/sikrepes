<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Aktivitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h3 class="mb-4">Log Aktivitas Admin & Pelanggan</h3>
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>No</th><th>Nama User</th><th>Role</th><th>Aktivitas</th><th>Waktu</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM log_aktivitas ORDER BY waktu DESC");
        $no = 1;
        while($row = $result->fetch_assoc()) {
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_user']) ?></td>
          <td><?= ucfirst($row['role']) ?></td>
          <td><?= $row['aktivitas'] ?></td>
          <td><?= $row['waktu'] ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>
