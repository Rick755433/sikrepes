<?php
include 'koneksi.php';
$result = $conn->query("SELECT * FROM admin");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manajemen Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body>
  <div class="container mt-5">
    <h3 class="mb-4">Daftar Admin</h3>
    <a href="tambah_admin.php" class="btn btn-primary mb-3">Tambah Admin</a>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Username</th>
          <th>Password</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>$no</td>
                  <td>{$row['username']}</td>
                  <td>{$row['password']}</td>
                </tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
