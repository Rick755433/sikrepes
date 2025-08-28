<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Admin - RentalStation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/a2e0ad4c09.js" crossorigin="anonymous"></script>
  <style>
    :root {
      --bg1: #0b1020;
      --bg2: #0f1730;
      --glass: rgba(255, 255, 255, 0.06);
      --glass-border: rgba(255, 255, 255, 0.12);
      --text: #e8ecf1;
      --muted: #aeb7c2;
      --primary: #4f46e5;
      --accent: #06b6d4;
      --danger: #ef4444;
      --success: #22c55e;
      --warning: #f59e0b;
    }
    body {
      background: radial-gradient(1200px 600px at 10% 10%, #1a245a33, transparent 70%),
                  radial-gradient(1000px 500px at 90% 20%, #0ea5e933, transparent 70%),
                  linear-gradient(160deg, var(--bg1), var(--bg2));
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .topbar {
      background: var(--glass) !important;
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--glass-border);
    }
    .brand {
      font-weight: 800;
      letter-spacing: 0.5px;
      text-shadow: 0 0 24px rgba(79, 70, 229, 0.3);
    }
    .page-container {
      flex: 1;
      padding: 32px 16px;
    }
    .stat-card {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      border-radius: 18px;
      padding: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25), inset 0 1px 0 rgba(255,255,255,0.06);
      transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .stat-card:hover {
      transform: translateY(-6px);
      border-color: rgba(79,70,229,.45);
      box-shadow: 0 20px 45px rgba(0,0,0,0.35);
    }
    .stat-label { color: var(--muted); font-weight: 600; font-size: .9rem; }
    .stat-value { font-size: 1.8rem; font-weight: 800; }
    .quick-actions .btn {
      border-radius: 14px;
      padding: 10px 14px;
      border: 1px solid var(--glass-border);
      background: var(--glass);
      color: var(--text);
    }
    .quick-actions .btn:hover { border-color: rgba(255,255,255,0.3); }
    .module-card {
      background: var(--glass);
      border: 1px solid var(--glass-border);
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
      overflow: hidden;
      transition: transform .25s ease, border-color .25s ease;
    }
    .module-card:hover { transform: translateY(-6px); border-color: rgba(79,70,229,.45); }
    .module-card .card-body { color: var(--text); }
    .section-title { font-weight: 800; letter-spacing: .3px; }
    footer { background: transparent; color: var(--muted); }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark topbar">
    <div class="container-fluid">
      <a class="navbar-brand brand" href="#">RentalStation Admin</a>
      <form class="d-none d-md-flex ms-auto me-3" role="search">
        <input class="form-control bg-transparent text-white" style="border-radius: 12px; border: 1px solid var(--glass-border);" type="search" placeholder="Cari menu…" aria-label="Search">
      </form>
      <div class="d-flex align-items-center gap-2">
        <span class="navbar-text me-2">👋 Halo, <?= $_SESSION['username']; ?></span>
        <a href="logout.php" class="btn btn-sm" style="background: var(--danger); color: white; border-radius: 10px;">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container page-container">
    <!-- Kartu Statistik -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="stat-label">Konsol</div>
              <div class="stat-value">—</div>
            </div>
            <div class="fs-3" style="color: var(--accent);"><i class="fa-solid fa-gamepad"></i></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="stat-label">Pelanggan</div>
              <div class="stat-value">—</div>
            </div>
            <div class="fs-3" style="color: var(--success);"><i class="fa-solid fa-users"></i></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="stat-label">Pending</div>
              <div class="stat-value">—</div>
            </div>
            <div class="fs-3" style="color: var(--warning);"><i class="fa-solid fa-receipt"></i></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="stat-label">Jadwal Hari Ini</div>
              <div class="stat-value">—</div>
            </div>
            <div class="fs-3" style="color: var(--primary);"><i class="fa-solid fa-calendar-check"></i></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Aksi Cepat -->
    <div class="quick-actions mb-4 d-flex flex-wrap gap-2">
      <a class="btn btn-sm" href="ps.php"><i class="fa-solid fa-gamepad me-2"></i>Kelola Konsol</a>
      <a class="btn btn-sm" href="pelanggan.php"><i class="fa-solid fa-users me-2"></i>Kelola Pelanggan</a>
      <a class="btn btn-sm" href="konfirmasi.php"><i class="fa-solid fa-check-circle me-2"></i>Konfirmasi Pemesanan</a>
      <a class="btn btn-sm" href="jadwal.php"><i class="fa-solid fa-clock me-2"></i>Jadwal Sewa</a>
      <a class="btn btn-sm" href="restock.php"><i class="fa-solid fa-boxes-stacked me-2"></i>Restock</a>
      <a class="btn btn-sm" href="laporan.php"><i class="fa-solid fa-coins me-2"></i>Laporan Keuangan</a>
    </div>

    <!-- Modul -->
    <div class="row g-3">
      <div class="col-md-4">
        <div class="module-card h-100">
          <div class="card-body text-center">
            <i class="fa-solid fa-gamepad fa-2x mb-2" style="color: var(--accent);"></i>
            <h5 class="card-title section-title">Data Konsol</h5>
            <p class="text-muted">Kelola unit PS, status dan ketersediaan.</p>
            <a href="ps.php" class="btn btn-light mt-2">Masuk</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="module-card h-100">
          <div class="card-body text-center">
            <i class="fa-solid fa-users fa-2x mb-2" style="color: var(--success);"></i>
            <h5 class="card-title section-title">Data Pelanggan</h5>
            <p class="text-muted">Kelola data pelanggan dan histori.</p>
            <a href="useraktivitas.php" class="btn btn-light mt-2">Masuk</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="module-card h-100">
          <div class="card-body text-center">
            <i class="fa-solid fa-clock fa-2x mb-2" style="color: var(--warning);"></i>
            <h5 class="card-title section-title">Jadwal Sewa</h5>
            <p class="text-muted">Lihat dan atur jadwal penyewaan.</p>
            <a href="jadwal.php" class="btn btn-light mt-2">Masuk</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="module-card h-100">
          <div class="card-body text-center">
            <i class="fa-solid fa-check-circle fa-2x mb-2" style="color: var(--primary);"></i>
            <h5 class="card-title section-title">Konfirmasi</h5>
            <p class="text-muted">Validasi pemesanan pelanggan.</p>
            <a href="konfirmasi.php" class="btn btn-light mt-2">Masuk</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="module-card h-100">
          <div class="card-body text-center">
            <i class="fa-solid fa-boxes-stacked fa-2x mb-2" style="color: var(--muted);"></i>
            <h5 class="card-title section-title">Restock</h5>
            <p class="text-muted">Kelola stok barang & aksesoris.</p>
            <a href="restock.php" class="btn btn-light mt-2">Masuk</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Laporan Keuangan (Embed) -->
    <div class="row g-3 mt-4">
      <div class="col-12">
        <div class="module-card h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="card-title section-title m-0">Laporan Keuangan</h5>
              <a href="laporan.php" class="btn btn-light btn-sm">Buka Halaman</a>
            </div>
            <div class="ratio" style="--bs-aspect-ratio: 200%; border-radius: 14px; overflow: hidden; border: 1px solid var(--glass-border);">
              <iframe src="laporan.php" style="width:100%; height:100%; border:0; background: #fff;"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="text-center py-3 mt-auto">
    &copy; <?= date('Y'); ?> RentalStation. Semua hak dilindungi.
  </footer>
</body>
</html>
