<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password_plain = $_POST['password'];
  $role = 'admin';

  // Hash password
  $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

  // Cek username
  $cek = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $cek->bind_param("s", $username);
  $cek->execute();
  $result = $cek->get_result();

  if ($result && $result->num_rows > 0) {
    echo "<script>alert('Username sudah digunakan'); window.location='tambah_admin.php';</script>";
    exit;
  }

  // Insert admin
  $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $password_hashed, $role);

  if ($stmt->execute()) {
    echo "<script>alert('Admin berhasil ditambahkan!'); window.location='index.php';</script>";
  } else {
    echo "Gagal menambahkan admin: " . $stmt->error;
  }
}
?>

<!-- Form Desain -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #667eea, #764ba2);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      width: 100%;
      max-width: 400px;
      border: none;
      border-radius: 1rem;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
      padding: 30px;
      background-color: #fff;
    }
    .btn-custom {
      background-color: #667eea;
      border: none;
    }
    .btn-custom:hover {
      background-color: #5a67d8;
    }
  </style>
</head>
<body>

  <div class="card">
    <h4 class="text-center mb-4 fw-bold text-primary">Tambah Admin</h4>
    <form method="post">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-custom text-white w-100">Tambah Admin</button>
    </form>
  </div>

</body>
</html>
