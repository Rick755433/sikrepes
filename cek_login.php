<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit;
}

// Ambil data unit dari database
$query = "SELECT * FROM ps_unit WHERE status = 'tersedia'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🎮 RentalStation - Pengalaman Sewa PS Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --neon-blue: #00d4ff;
      --neon-purple: #b026ff;
      --neon-pink: #ff006e;
      --neon-green: #8fff00;
      --dark-bg: #0a0a0f;
      --darker-bg: #050508;
      --glass-bg: rgba(255, 255, 255, 0.05);
      --glass-border: rgba(255, 255, 255, 0.1);
      --card-bg: rgba(20, 20, 35, 0.8);
      --text-primary: #ffffff;
      --text-secondary: #a0a0b8;
      --gradient-main: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
      --gradient-card: linear-gradient(145deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
    }
    
    * {
      box-sizing: border-box;
    }
    
    body {
      background: var(--dark-bg);
      min-height: 100vh;
      font-family: 'Inter', sans-serif;
      color: var(--text-primary);
      overflow-x: hidden;
      position: relative;
    }
    
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 80%, var(--neon-purple) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, var(--neon-blue) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, var(--neon-pink) 0%, transparent 50%);
      opacity: 0.1;
      z-index: -2;
      animation: backgroundShift 20s ease-in-out infinite;
    }
    
    @keyframes backgroundShift {
      0%, 100% { transform: scale(1) rotate(0deg); }
      50% { transform: scale(1.1) rotate(5deg); }
    }
    
    /* Particle Animation */
    .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      pointer-events: none;
    }
    
    .particle {
      position: absolute;
      background: var(--neon-blue);
      border-radius: 50%;
      opacity: 0.6;
      animation: float 15s infinite linear;
    }
    
    .particle:nth-child(1) { width: 4px; height: 4px; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { width: 6px; height: 6px; left: 20%; animation-delay: 2s; background: var(--neon-purple); }
    .particle:nth-child(3) { width: 3px; height: 3px; left: 30%; animation-delay: 4s; }
    .particle:nth-child(4) { width: 5px; height: 5px; left: 40%; animation-delay: 6s; background: var(--neon-pink); }
    .particle:nth-child(5) { width: 4px; height: 4px; left: 50%; animation-delay: 8s; }
    .particle:nth-child(6) { width: 7px; height: 7px; left: 60%; animation-delay: 10s; background: var(--neon-green); }
    .particle:nth-child(7) { width: 3px; height: 3px; left: 70%; animation-delay: 12s; }
    .particle:nth-child(8) { width: 5px; height: 5px; left: 80%; animation-delay: 14s; background: var(--neon-purple); }
    .particle:nth-child(9) { width: 4px; height: 4px; left: 90%; animation-delay: 16s; }
    
    @keyframes float {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      10% { opacity: 0.6; }
      90% { opacity: 0.6; }
      100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
    }
    
    /* Navigation */
    .navbar {
      background: var(--glass-bg) !important;
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--glass-border);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      transition: all 0.3s ease;
    }
    
    .navbar-brand {
      font-family: 'Orbitron', monospace;
      font-weight: 700;
      font-size: 1.5rem;
      color: var(--text-primary) !important;
      text-shadow: 0 0 20px var(--neon-blue);
      transition: all 0.3s ease;
      position: relative;
    }
    
    .navbar-brand::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
      opacity: 0;
      z-index: -1;
      border-radius: 8px;
      filter: blur(10px);
      transition: opacity 0.3s ease;
    }
    
    .navbar-brand:hover {
      transform: scale(1.05);
      color: var(--neon-blue) !important;
    }
    
    .navbar-brand:hover::before {
      opacity: 0.3;
    }
    
    .navbar .btn-outline-danger {
      border: 2px solid var(--neon-pink);
      color: var(--neon-pink);
      background: transparent;
      border-radius: 25px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .navbar .btn-outline-danger::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: var(--neon-pink);
      transition: left 0.3s ease;
      z-index: -1;
    }
    
    .navbar .btn-outline-danger:hover {
      color: white !important;
      border-color: var(--neon-pink);
      box-shadow: 0 0 20px var(--neon-pink);
    }
    
    .navbar .btn-outline-danger:hover::before {
      left: 0;
    }
    
    /* Hero Section */
    .hero-section {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border: 1px solid var(--glass-border);
      color: var(--text-primary);
      padding: 4rem 0;
      margin: 2rem auto 4rem;
      border-radius: 30px;
      position: relative;
      overflow: hidden;
      box-shadow: 
        0 20px 40px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--gradient-main);
      opacity: 0.1;
      z-index: -1;
    }
    
    .hero-section::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: 
        radial-gradient(circle, var(--neon-blue) 1px, transparent 1px),
        radial-gradient(circle, var(--neon-purple) 1px, transparent 1px);
      background-size: 40px 40px, 60px 60px;
      background-position: 0 0, 30px 30px;
      opacity: 0.1;
      animation: moveGrid 30s linear infinite;
      z-index: -1;
    }
    
    @keyframes moveGrid {
      0% { transform: translate(0, 0); }
      100% { transform: translate(40px, 40px); }
    }
    
    .hero-title {
      font-family: 'Orbitron', monospace;
      font-weight: 900;
      font-size: 3.5rem;
      background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple), var(--neon-pink));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: 0 0 30px rgba(0, 212, 255, 0.5);
      animation: titleGlow 3s ease-in-out infinite alternate;
    }
    
    @keyframes titleGlow {
      0% { filter: brightness(1) drop-shadow(0 0 10px var(--neon-blue)); }
      100% { filter: brightness(1.2) drop-shadow(0 0 20px var(--neon-purple)); }
    }
    
    .hero-subtitle {
      font-size: 1.3rem;
      color: var(--text-secondary);
      margin-bottom: 2rem;
      opacity: 0.9;
      animation: fadeInUp 1s ease-out 0.5s both;
    }
    
    /* PlayStation Cards */
    .ps-card {
      background: var(--card-bg);
      backdrop-filter: blur(20px);
      border: 1px solid var(--glass-border);
      border-radius: 25px;
      box-shadow: 
        0 15px 35px rgba(0, 0, 0, 0.3),
        0 5px 15px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      overflow: hidden;
      position: relative;
      transform-style: preserve-3d;
      animation: slideInUp 0.6s ease-out;
      animation-fill-mode: both;
    }
    
    .ps-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--gradient-card);
      opacity: 0;
      transition: opacity 0.3s ease;
      z-index: 1;
      pointer-events: none;
    }
    
    .ps-card:nth-child(1) { animation-delay: 0.1s; }
    .ps-card:nth-child(2) { animation-delay: 0.2s; }
    .ps-card:nth-child(3) { animation-delay: 0.3s; }
    .ps-card:nth-child(4) { animation-delay: 0.4s; }
    .ps-card:nth-child(5) { animation-delay: 0.5s; }
    .ps-card:nth-child(6) { animation-delay: 0.6s; }
    
    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(50px) rotateX(-20deg);
      }
      to {
        opacity: 1;
        transform: translateY(0) rotateX(0deg);
      }
    }
    
    .ps-card:hover {
      transform: translateY(-20px) scale(1.02);
      box-shadow: 
        0 30px 60px rgba(0, 0, 0, 0.4),
        0 0 30px var(--neon-blue),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
      border-color: var(--neon-blue);
    }
    
    .ps-card:hover::before {
      opacity: 1;
    }
    
    .card-img-top {
      height: 280px;
      object-fit: cover;
      background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
      transition: all 0.4s ease;
      border-radius: 20px 20px 0 0;
      position: relative;
      z-index: 2;
    }
    
    .ps-card:hover .card-img-top {
      transform: scale(1.05);
      filter: brightness(1.1) contrast(1.1);
    }
    
    .ps-badge {
      position: absolute;
      top: 20px;
      right: 20px;
      background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
      color: var(--text-primary);
      padding: 10px 16px;
      border-radius: 30px;
      font-size: 0.85rem;
      font-weight: 600;
      box-shadow: 
        0 8px 16px rgba(143, 255, 0, 0.3),
        0 0 20px rgba(143, 255, 0, 0.2);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      z-index: 10;
      transition: all 0.3s ease;
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { box-shadow: 0 8px 16px rgba(143, 255, 0, 0.3), 0 0 20px rgba(143, 255, 0, 0.2); }
      50% { box-shadow: 0 8px 16px rgba(143, 255, 0, 0.5), 0 0 30px rgba(143, 255, 0, 0.4); }
    }
    
    .ps-card:hover .ps-badge {
      transform: scale(1.1);
      animation: none;
      box-shadow: 0 0 25px var(--neon-green);
    }
    
    .price-tag {
      background: linear-gradient(45deg, var(--neon-purple), var(--neon-pink));
      color: var(--text-primary);
      padding: 15px 25px;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1.2rem;
      display: inline-block;
      margin-bottom: 20px;
      transition: all 0.3s ease;
      box-shadow: 
        0 8px 20px rgba(176, 38, 255, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
      z-index: 3;
    }
    
    .ps-card:hover .price-tag {
      transform: scale(1.05);
      box-shadow: 
        0 12px 25px rgba(176, 38, 255, 0.4),
        0 0 30px rgba(176, 38, 255, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }
    
    .btn-rent {
      background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
      border: 2px solid transparent;
      border-radius: 30px;
      padding: 15px 35px;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.4s ease;
      color: var(--text-primary);
      position: relative;
      overflow: hidden;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 
        0 8px 20px rgba(0, 212, 255, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
      z-index: 3;
    }
    
    .btn-rent::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, var(--neon-purple), var(--neon-pink));
      opacity: 0;
      transition: opacity 0.3s ease;
      z-index: -1;
    }
    
    .btn-rent:hover {
      transform: scale(1.05);
      box-shadow: 
        0 15px 35px rgba(0, 212, 255, 0.5),
        0 0 40px rgba(0, 212, 255, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
      color: var(--text-primary) !important;
    }
    
    .btn-rent:hover::before {
      opacity: 1;
    }
    
    .feature-list {
      list-style: none;
      padding: 0;
      margin: 20px 0;
      position: relative;
      z-index: 3;
    }
    
    .feature-list li {
      padding: 8px 0;
      color: var(--text-secondary);
      font-size: 0.95rem;
      transition: all 0.3s ease;
      position: relative;
      padding-left: 25px;
    }
    
    .feature-list li:hover {
      color: var(--neon-blue);
      transform: translateX(5px);
    }
    
    .feature-list li::before {
      content: "⚡";
      position: absolute;
      left: 0;
      color: var(--neon-green);
      font-size: 1.1rem;
      animation: sparkle 2s infinite ease-in-out;
    }
    
    @keyframes sparkle {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.2); }
    }
    
    .stats-card {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border: 1px solid var(--glass-border);
      border-radius: 20px;
      padding: 2rem 1.5rem;
      text-align: center;
      margin-bottom: 20px;
      transition: all 0.4s ease;
      box-shadow: 
        0 8px 20px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      animation: float 4s ease-in-out infinite;
      position: relative;
      overflow: hidden;
    }
    
    .stats-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--gradient-card);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .stats-card:nth-child(1) { animation-delay: 0s; }
    .stats-card:nth-child(2) { animation-delay: 1.3s; }
    .stats-card:nth-child(3) { animation-delay: 2.6s; }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }
    
    .stats-card:hover {
      transform: scale(1.08) translateY(-5px);
      box-shadow: 
        0 20px 40px rgba(0, 0, 0, 0.3),
        0 0 30px var(--neon-blue),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
      border-color: var(--neon-blue);
    }
    
    .stats-card:hover::before {
      opacity: 1;
    }
    
    .stats-card i {
      transition: all 0.4s ease;
      position: relative;
      z-index: 2;
    }
    
    .stats-card:hover i {
      transform: scale(1.3) rotate(10deg);
      filter: drop-shadow(0 0 10px currentColor);
    }
    
    .stats-card h4 {
      color: var(--text-primary);
      font-weight: 700;
      font-size: 2rem;
      margin: 15px 0 10px;
      font-family: 'Orbitron', monospace;
      position: relative;
      z-index: 2;
    }
    
    .stats-card p {
      color: var(--text-secondary);
      font-weight: 500;
      position: relative;
      z-index: 2;
    }
    
    .welcome-text {
      font-size: 1.1rem;
      opacity: 0.9;
      animation: fadeInUp 1s ease-out;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 0.9;
        transform: translateY(0);
      }
    }
    
    .section-title {
      color: var(--text-primary);
      font-weight: 700;
      font-family: 'Orbitron', monospace;
      text-shadow: 0 0 20px var(--neon-blue);
      animation: fadeInUp 1s ease-out 0.5s both;
      background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .empty-state {
      background: var(--glass-bg);
      backdrop-filter: blur(20px);
      border: 1px solid var(--glass-border);
      border-radius: 25px;
      padding: 4rem 3rem;
      text-align: center;
      animation: slideInUp 0.8s ease-out;
      box-shadow: 
        0 20px 40px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      position: relative;
      overflow: hidden;
    }
    
    .empty-state::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--gradient-card);
      opacity: 0.5;
    }
    
    .empty-state i {
      animation: float 3s ease-in-out infinite;
      color: var(--neon-blue);
      position: relative;
      z-index: 2;
    }
    
    .empty-state h4,
    .empty-state p {
      color: var(--text-primary);
      position: relative;
      z-index: 2;
    }
    
    .empty-state .btn-primary {
      background: linear-gradient(45deg, var(--neon-blue), var(--neon-purple));
      border: none;
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
      position: relative;
      z-index: 2;
    }
    
    .empty-state .btn-primary:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 25px rgba(0, 212, 255, 0.4);
    }
    
    /* Card body styling */
    .card-body {
      background: transparent;
      color: var(--text-primary);
      position: relative;
      z-index: 3;
      padding: 2rem 1.5rem;
    }
    
    .card-title {
      color: var(--text-primary);
      font-weight: 700;
      font-size: 1.4rem;
      margin-bottom: 15px;
    }
    
    .text-muted {
      color: var(--text-secondary) !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.5rem;
      }
      
      .ps-card:hover {
        transform: translateY(-10px) scale(1.01);
      }
      
      .stats-card {
        animation: none;
      }
      
      .hero-section {
        margin: 1rem;
        padding: 2rem 0;
      }
    }
  </style>
</head>
<body>
  <!-- Particle Background -->
  <div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: rgba(255,255,255,0.06); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(255,255,255,0.12);">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">
        <i class="fas fa-gamepad me-2"></i>RentalStation
      </a>
      <div class="ms-auto d-flex align-items-center">
        <span class="me-3 text-light">
          <i class="fas fa-user-astronaut me-2"></i>
          <?= htmlspecialchars($_SESSION['username']) ?>
        </span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">
          <i class="fas fa-rocket me-1"></i>Logout
        </a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section" style="margin-top: 90px;">
    <div class="container text-center">
      <h1 class="hero-title mb-4">
        <i class="fas fa-vr-cardboard me-3"></i>
        Sewa PlayStation Dengan Mudah
      </h1>
      <p class="hero-subtitle mb-5">Pilih konsol favorit Anda dan nikmati pengalaman gaming terbaik untuk acara, mabar, atau akhir pekan seru.</p>
      
      <div class="row justify-content-center">
        <div class="col-md-3">
          <div class="stats-card">
            <i class="fas fa-gamepad fa-3x mb-3" style="color: var(--neon-blue);"></i>
            <h4><?= $result->num_rows ?></h4>
            <p class="mb-0">Unit Tersedia</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stats-card">
            <i class="fas fa-bolt fa-3x mb-3" style="color: var(--neon-green);"></i>
            <h4>24/7</h4>
            <p class="mb-0">Dukungan Pelanggan</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stats-card">
            <i class="fas fa-crown fa-3x mb-3" style="color: var(--neon-pink);"></i>
            <h4>4.9</h4>
            <p class="mb-0">Rating Layanan</p>
          </div>
        </div>
      </div>
      
      <!-- Pemesanan Button -->
      <div class="row justify-content-center mt-4">
        <div class="col-md-6">
          <a href="pemesanan.php" class="btn btn-rent btn-lg w-100" style="font-size: 1.2rem; padding: 20px;">
            <i class="fas fa-calendar-check me-3"></i>
            Buat Pemesanan Baru
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container" style="margin-top: 2rem;">
    <div class="row">
      <div class="col-12">
        <h2 class="text-center mb-5 section-title">
          <i class="fas fa-rocket me-3"></i>Pilih Konsol Favorit Anda
        </h2>
      </div>
    </div>
    
    <!-- Pricelist Button Section -->
    <div class="row justify-content-center mb-4">
      <div class="col-md-4">
        <a href="ps.php" class="btn btn-rent w-100" style="background: linear-gradient(45deg, var(--neon-green), var(--neon-blue)); border: none; padding: 15px 25px; font-size: 1.1rem;">
          <i class="fas fa-tags me-2"></i>Lihat Pricelist Lengkap
        </a>
      </div>
    </div>

    <div class="row">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <?php
            // Tentukan harga dan fitur berdasarkan nama unit
            $isPS5 = stripos($row['nama_unit'], '5') !== false;
            $isPS4 = stripos($row['nama_unit'], '4') !== false;
            $isSwitch = stripos($row['nama_unit'], 'switch') !== false;
            
            if ($isPS5) {
              $harga = 25000;
              $features = ['DualSense Haptic Controller', 'Ultra 4K Gaming', 'Lightning SSD 825GB', 'Real-time Ray Tracing'];
              $gambar = 'ps5.jpg';
              $description = 'Next-gen PlayStation 5 with cutting-edge technology';
            } elseif ($isPS4) {
              $harga = 20000;
              $features = ['Precision DualShock 4', 'Enhanced Full HD', 'Extended HDD 1TB', 'VR Compatible'];
              $gambar = 'ps4.jpg';
              $description = 'PlayStation 4 Pro delivering optimal performance';
            } else {
              $harga = 15000;
              $features = ['Innovative Joy-Cons', 'Hybrid Gaming', 'Immersive HD Rumble', 'Nintendo Switch Magic'];
              $gambar = 'switch.jpg';
              $description = 'Nintendo Switch for portable gaming adventures';
            }
          ?>
          
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card ps-card h-100">
              <div class="position-relative">
                <img src="gambar/<?= $gambar ?>" class="card-img-top" alt="<?= $row['nama_unit'] ?>">
                <div class="ps-badge">
                  <i class="fas fa-rocket me-1"></i>Tersedia
                </div>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold"><?= $row['nama_unit'] ?></h5>
                <p class="text-muted mb-3"><?= $description ?></p>
                
                <ul class="feature-list">
                  <?php foreach ($features as $feature): ?>
                    <li><?= $feature ?></li>
                  <?php endforeach; ?>
                </ul>
                
                <div class="mt-auto">
                  <div class="price-tag text-center w-100">
                    Rp <?= number_format($harga, 0, ',', '.') ?>/jam
                  </div>
                  <a href="pemesanan.php" class="btn btn-rent w-100">
                    <i class="fas fa-bolt me-2"></i>Sewa Sekarang
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="empty-state">
            <i class="fas fa-satellite-dish fa-4x mb-4"></i>
            <h4>Semua Unit Sedang Digunakan</h4>
            <p>Mohon cek kembali nanti atau hubungi kami untuk informasi ketersediaan.</p>
            <a href="dashboard.php" class="btn btn-primary">
              <i class="fas fa-home me-2"></i>Kembali ke Dashboard
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
<!-- Pemesanan Button -->
<div class="row justify-content-center mt-4">
  <div class="col-md-6 mb-3">
    <a href="pemesanan.php" class="btn btn-rent btn-lg w-100" style="font-size: 1.2rem; padding: 20px;">
      <i class="fas fa-calendar-check me-3"></i>
      Buat Pemesanan Baru
    </a>
  </div>
  <div class="col-md-6">
    <a href="riwayat_pemesanan.php" class="btn btn-rent btn-lg w-100" style="font-size: 1.2rem; padding: 20px; background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));">
      <i class="fas fa-history me-3"></i>
      Riwayat Pemesanan
    </a>
  </div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
