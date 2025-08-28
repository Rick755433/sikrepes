<?php
include 'koneksi.php';
session_start();

// Tampilkan error jika ada
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Gunakan prepared statement
  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Verifikasi password hash
    if (password_verify($password, $row['password'])) {
      $_SESSION['username'] = $username;
      $_SESSION['role'] = $row['role'];
      $_SESSION['id_user'] = $row['id'];

      // Redirect berdasarkan role
      if ($row['role'] == 'admin') {
        header("Location: dashboard.php");
      } else {
        header("Location: cek_login.php");
      }
      exit;
    }
  }

  // Jika gagal login
  $error = "Login gagal. Username atau password salah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Login Sistem</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #4facfe, #00f2fe);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .login-card {
      background: #fff;
      padding: 30px;
      border-radius: 1rem;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
    }
  </style>
</head>
<body>
  
  <div class="login-card">
    <h4 class="text-center mb-4">Login Admin / Pelanggan</h4>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required />
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required />
      </div>
      <button class="btn btn-primary w-100">Login</button>
    </form>

    <!-- Tambahkan link register -->
    <div class="mt-3 text-center">
      Belum punya akun? 
      <a href="mbuh.php" class="btn btn-link">Register Now</a>
    </div>
  </div>


</body>
</html>
