<?php
session_start();
include 'koneksi.php';

// Ambil data barang dari tabel restock
$query = "SELECT * FROM restock ORDER BY id DESC";
$result = $conn->query($query);

// Hitung total barang
$total_items = $result->num_rows;
$total_value = 0;
$items_data = [];

while ($row = $result->fetch_assoc()) {
    $items_data[] = $row;
    $total_value += ($row['jumlah'] * $row['harga']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog PS - Rental Gaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --accent-color: #f093fb;
            --neon-color: #00ff88;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            position: relative;
            overflow-x: hidden;
        }

        /* Navigation Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--neon-color) !important;
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.5);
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
            background: linear-gradient(45deg, var(--neon-color), var(--primary-color));
            opacity: 0;
            z-index: -1;
            border-radius: 8px;
            filter: blur(10px);
            transition: opacity 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            color: var(--neon-color) !important;
        }

        .navbar-brand:hover::before {
            opacity: 0.3;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            margin: 0 10px;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: var(--neon-color) !important;
            background: rgba(0, 255, 136, 0.1);
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            color: var(--neon-color) !important;
            background: rgba(0, 255, 136, 0.15);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--neon-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-nav .nav-link:hover::before {
            width: 80%;
        }

        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(0, 255, 136, 0.25);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, var(--neon-color), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            box-shadow: 0 0 15px rgba(0, 255, 136, 0.3);
        }

        .user-name {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--danger-color), #f87171);
            border: none;
            border-radius: 20px;
            color: white;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.3;
        }

        .floating-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--neon-color);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-particle:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .floating-particle:nth-child(2) { top: 60%; right: 15%; animation-delay: 2s; }
        .floating-particle:nth-child(3) { bottom: 30%; left: 20%; animation-delay: 4s; }
        .floating-particle:nth-child(4) { top: 40%; left: 60%; animation-delay: 1s; }
        .floating-particle:nth-child(5) { top: 80%; right: 30%; animation-delay: 3s; }
        .floating-particle:nth-child(6) { bottom: 60%; right: 60%; animation-delay: 5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
            50% { transform: translateY(-20px) scale(1.2); opacity: 1; }
        }

        /* Main Container */
        .main-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            padding: 20px;
            margin-top: 80px; /* Add margin for fixed navbar */
        }

        /* Header Section */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px 0;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 136, 0.1), transparent);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .page-header h1 {
            color: var(--neon-color);
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.5);
            position: relative;
            z-index: 2;
        }

        .page-header p {
            color: #ffffff;
            font-size: 1.2rem;
            margin: 0;
            position: relative;
            z-index: 2;
        }

        .header-logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--neon-color), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            color: white;
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.5);
            position: relative;
            z-index: 2;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--neon-color), var(--primary-color));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 255, 136, 0.2);
            border-color: var(--neon-color);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--neon-color), var(--primary-color));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin: 0 auto 15px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--neon-color);
            margin-bottom: 5px;
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.3);
        }

        .stat-label {
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Search and Filter */
        .search-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .search-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            color: white;
            padding: 15px 20px;
            width: 100%;
            font-size: 1rem;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--neon-color);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.3);
        }

        /* Items Grid */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .item-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .item-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 255, 136, 0.3);
            border-color: var(--neon-color);
        }

        .item-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .item-card:hover .item-image::before {
            transform: translateX(100%);
        }

        .item-content {
            padding: 25px;
        }

        .item-title {
            color: var(--neon-color);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.3);
        }

        .item-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .detail-item {
            text-align: center;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .detail-value {
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }

        .item-price {
            text-align: center;
            padding: 15px;
            background: linear-gradient(135deg, var(--neon-color), var(--primary-color));
            color: white;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .price-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            opacity: 0.9;
        }

        .price-value {
            font-size: 1.5rem;
            font-weight: 800;
        }

        .item-actions {
            display: flex;
            gap: 10px;
        }

        .btn-order {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, var(--success-color), #34d399);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-detail {
            padding: 12px 20px;
            background: linear-gradient(135deg, var(--info-color), #60a5fa);
            border: none;
            border-radius: 15px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
            color: white;
            text-decoration: none;
        }

        /* Navigation */
        .navigation {
            text-align: center;
            margin-top: 40px;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
        }

        .nav-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(124, 58, 237, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: rgba(255, 255, 255, 0.7);
        }

        .empty-state i {
            font-size: 5rem;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.3);
        }

        .empty-state h3 {
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }
            
            .page-header h1 {
                font-size: 2.5rem;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .items-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .floating-particle {
                display: none;
            }

            .navbar-nav {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(20px);
                border-radius: 15px;
                padding: 20px;
                margin-top: 15px;
            }

            .user-info {
                flex-direction: column;
                gap: 10px;
                margin-top: 15px;
            }
        }

        @media (max-width: 480px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .header-logo {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: none;
        }

        .loading.active {
            display: inline-block;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Navigation Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-gamepad me-2"></i>RentalStation
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="ps.php">
                            <i class="fas fa-gamepad me-1"></i>Katalog PS
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pemesanan.php">
                            <i class="fas fa-shopping-cart me-1"></i>Pemesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="riwayat_pemesanan.php">
                            <i class="fas fa-history me-1"></i>Riwayat
                        </a>
                    </li>
                </ul>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-name">
                        <?php if (isset($_SESSION['username'])): ?>
                            <?= htmlspecialchars($_SESSION['username']) ?>
                        <?php else: ?>
                            Guest
                        <?php endif; ?>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
        <div class="floating-particle"></div>
    </div>

    <div class="main-container">
        <!-- Header -->
        <div class="page-header">
            <div class="header-logo">
                <i class="fas fa-gamepad"></i>
            </div>
            <h1>Katalog PS Gaming</h1>
            <p>Temukan PS favoritmu untuk disewa</p>
        </div>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <div class="stat-value"><?= $total_items ?></div>
                <div class="stat-label">Total Barang</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-value">Rp <?= number_format($total_value, 0, ',', '.') ?></div>
                <div class="stat-label">Total Nilai</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value">24/7</div>
                <div class="stat-label">Tersedia</div>
            </div>
        </div>

        <!-- Search -->
        <div class="search-container">
            <input type="text" class="search-input" id="searchInput" placeholder="Cari PS favoritmu...">
        </div>

        <!-- Items Grid -->
        <?php if (empty($items_data)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Tidak ada barang tersedia</h3>
                <p>Belum ada PS yang tersedia untuk disewa saat ini.</p>
            </div>
        <?php else: ?>
            <div class="items-grid" id="itemsGrid">
                <?php foreach ($items_data as $item): ?>
                    <div class="item-card" data-name="<?= strtolower(htmlspecialchars($item['nama_barang'])) ?>">
                        <div class="item-image">
                            <?php
                            // Generate image based on item name or use default
                            $imageClass = 'fas fa-gamepad';
                            if (stripos($item['nama_barang'], 'ps4') !== false) {
                                $imageClass = 'fas fa-tv';
                            } elseif (stripos($item['nama_barang'], 'ps5') !== false) {
                                $imageClass = 'fas fa-tv';
                            } elseif (stripos($item['nama_barang'], 'controller') !== false) {
                                $imageClass = 'fas fa-gamepad';
                            } elseif (stripos($item['nama_barang'], 'headset') !== false) {
                                $imageClass = 'fas fa-headphones';
                            }
                            ?>
                            <i class="<?= $imageClass ?>"></i>
                        </div>
                        
                        <div class="item-content">
                            <h3 class="item-title"><?= htmlspecialchars($item['nama_barang']) ?></h3>
                            
                            <div class="item-details">
                                <div class="detail-item">
                                    <div class="detail-label">Stok</div>
                                    <div class="detail-value"><?= $item['jumlah'] ?></div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-label">Kondisi</div>
                                    <div class="detail-value">Baru</div>
                                </div>
                            </div>
                            
                            <div class="item-price">
                                <div class="price-label">Harga Sewa per Jam</div>
                                <div class="price-value">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                            </div>
                            
                            <div class="item-actions">
                                <a href="pemesanan.php" class="btn-order">
                                    <i class="fas fa-shopping-cart"></i>
                                    Sewa Sekarang
                                </a>
                                <a href="#" class="btn-detail" onclick="showItemDetail('<?= htmlspecialchars($item['nama_barang']) ?>', <?= $item['harga'] ?>, <?= $item['jumlah'] ?>)">
                                    <i class="fas fa-info-circle"></i>
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div class="navigation">
            <a href="index.php" class="nav-btn">
                <i class="fas fa-home"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.item-card');
            
            items.forEach(item => {
                const itemName = item.dataset.name;
                if (itemName.includes(searchTerm)) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.5s ease';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Item detail modal
        function showItemDetail(name, price, stock) {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1000;
                backdrop-filter: blur(10px);
            `;
            
            modal.innerHTML = `
                <div style="
                    background: rgba(255, 255, 255, 0.1);
                    backdrop-filter: blur(20px);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    border-radius: 20px;
                    padding: 30px;
                    max-width: 500px;
                    width: 90%;
                    text-align: center;
                    color: white;
                ">
                    <h3 style="color: #00ff88; margin-bottom: 20px;">${name}</h3>
                    <div style="margin-bottom: 20px;">
                        <p><strong>Harga per Jam:</strong> Rp ${price.toLocaleString('id-ID')}</p>
                        <p><strong>Stok Tersedia:</strong> ${stock} unit</p>
                        <p><strong>Status:</strong> <span style="color: #00ff88;">Tersedia</span></p>
                    </div>
                    <div style="display: flex; gap: 15px; justify-content: center;">
                        <button onclick="this.closest('div').parentElement.remove()" style="
                            padding: 10px 20px;
                            background: #6b7280;
                            border: none;
                            border-radius: 10px;
                            color: white;
                            cursor: pointer;
                        ">Tutup</button>
                        <a href="pemesanan.php" style="
                            padding: 10px 20px;
                            background: #00ff88;
                            border: none;
                            border-radius: 10px;
                            color: #000;
                            text-decoration: none;
                            font-weight: bold;
                        ">Sewa Sekarang</a>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        }

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stats cards on load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.6s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });

            // Animate item cards on load
            const itemCards = document.querySelectorAll('.item-card');
            itemCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(30px)';
                    card.style.transition = 'all 0.8s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 50);
            });
        });

        // Add CSS animation for fadeIn
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
