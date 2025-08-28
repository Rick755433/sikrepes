<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Proses konfirmasi dengan prepared statement
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi == 'setujui') {
        // Ambil data pemesanan untuk menentukan pemasukan
        $get = $conn->prepare("SELECT id, nama_pemesan, total_harga FROM pemesanan WHERE id = ? LIMIT 1");
        $get->bind_param("i", $id);
        $get->execute();
        $result = $get->get_result();
        $order = $result ? $result->fetch_assoc() : null;

        // Setujui pemesanan
        $stmt = $conn->prepare("UPDATE pemesanan SET status = 'disetujui' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Catat pemasukan satu kali saja
        if ($order && isset($order['total_harga'])) {
            $keterangan = "Pemesanan ID $id";
            $cek = $conn->prepare("SELECT COUNT(*) AS c FROM pemasukan WHERE keterangan = ?");
            $cek->bind_param("s", $keterangan);
            $cek->execute();
            $cRes = $cek->get_result();
            $row = $cRes ? $cRes->fetch_assoc() : ['c' => 0];
            if ((int)$row['c'] === 0) {
                $jumlah = (int)$order['total_harga'];
                $kategori = 'Pemesanan';
                $ins = $conn->prepare("INSERT INTO pemasukan (tanggal, kategori, jumlah, keterangan) VALUES (CURDATE(), ?, ?, ?)");
                $ins->bind_param("sis", $kategori, $jumlah, $keterangan);
                $ins->execute();
            }
        }
    } elseif ($aksi == 'tolak') {
        $stmt = $conn->prepare("UPDATE pemesanan SET status = 'ditolak' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: konfirmasi.php");
    exit;
}

// Ambil data pemesanan + harga
$data = $conn->query("
    SELECT p.*, b.harga
    FROM pemesanan p
    JOIN barang b ON p.nama_barang = b.nama_barang
    ORDER BY p.id DESC
");

// Hitung statistik
$total_orders = 0;
$pending_orders = 0;
$approved_orders = 0;
$rejected_orders = 0;
$total_revenue = 0;

$orders_data = [];
while ($r = $data->fetch_assoc()) {
    $orders_data[] = $r;
    $total_orders++;
    
    if ($r['status'] == 'pending') $pending_orders++;
    elseif ($r['status'] == 'disetujui') {
        $approved_orders++;
        $total_revenue += $r['total_harga'];
    }
    elseif ($r['status'] == 'ditolak') $rejected_orders++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pemesanan - Dashboard Admin</title>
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
            --border-color: #e5e7eb;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 20px;
            padding: 30px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px 0;
            border-bottom: 3px solid var(--primary-color);
        }

        .page-header h1 {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .page-header p {
            color: #6b7280;
            font-size: 1.1rem;
            margin: 0;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
            padding: 25px;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card.total::before {
            background: linear-gradient(90deg, var(--primary-color), var(--info-color));
        }

        .stat-card.pending::before {
            background: linear-gradient(90deg, var(--warning-color), #fbbf24);
        }

        .stat-card.approved::before {
            background: linear-gradient(90deg, var(--success-color), #34d399);
        }

        .stat-card.rejected::before {
            background: linear-gradient(90deg, var(--danger-color), #f87171);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin: 0 auto 15px;
        }

        .stat-icon.total {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
        }

        .stat-icon.pending {
            background: linear-gradient(135deg, var(--warning-color), #fbbf24);
        }

        .stat-icon.approved {
            background: linear-gradient(135deg, var(--success-color), #34d399);
        }

        .stat-icon.rejected {
            background: linear-gradient(135deg, var(--danger-color), #f87171);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .stat-label {
            color: #6b7280;
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .table-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }

        .table-header i {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-right: 10px;
        }

        .table-header h4 {
            margin: 0;
            color: var(--dark-color);
            font-weight: 600;
        }

        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 15px;
            border-color: #e5e7eb;
            vertical-align: middle;
            white-space: nowrap;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.pending {
            background-color: #fef3c7;
            color: var(--warning-color);
        }

        .status-badge.approved {
            background-color: #dcfce7;
            color: var(--success-color);
        }

        .status-badge.rejected {
            background-color: #fee2e2;
            color: var(--danger-color);
        }

        .status-badge.cancelled {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
            border: none;
            min-width: 80px;
            justify-content: center;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }

        .btn-approve {
            background: linear-gradient(135deg, var(--success-color), #34d399);
            color: white;
        }

        .btn-reject {
            background: linear-gradient(135deg, var(--danger-color), #f87171);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280, #9ca3af);
            color: white;
        }

        .price-highlight {
            font-weight: 700;
            color: var(--success-color);
        }

        .id-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #d1d5db;
        }

        .empty-state h5 {
            margin-bottom: 10px;
            color: #374151;
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 10px;
                padding: 20px;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-action {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
<div class="main-container">
    <div class="page-header">
        <h1><i class="fas fa-clipboard-check me-3"></i>Konfirmasi Pemesanan</h1>
        <p>Kelola dan konfirmasi pesanan pelanggan</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card total">
            <div class="stat-icon total">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-value"><?= $total_orders ?></div>
            <div class="stat-label">Total Pesanan</div>
        </div>
        
        <div class="stat-card pending">
            <div class="stat-icon pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value"><?= $pending_orders ?></div>
            <div class="stat-label">Menunggu Konfirmasi</div>
        </div>
        
        <div class="stat-card approved">
            <div class="stat-icon approved">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value"><?= $approved_orders ?></div>
            <div class="stat-label">Disetujui</div>
        </div>
        
        <div class="stat-card rejected">
            <div class="stat-icon rejected">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-value"><?= $rejected_orders ?></div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>

    <!-- Revenue Summary -->
    <div class="stat-card total" style="margin-bottom: 30px;">
        <div class="stat-icon total">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-value">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
        <div class="stat-label">Total Pendapatan</div>
    </div>

    <!-- Orders Table -->
    <div class="table-container">
        <div class="table-header">
            <i class="fas fa-list-ul"></i>
            <h4>Daftar Pemesanan</h4>
        </div>
        
        <?php if (empty($orders_data)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h5>Tidak ada pesanan</h5>
                <p>Belum ada pesanan yang masuk saat ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Barang</th>
                            <th>Pemesan</th>
                            <th>Kontak</th>
                            <th>Tanggal Sewa</th>
                            <th>Tipe</th>
                            <th>Durasi</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders_data as $r): ?>
                        <tr>
                            <td><span class="id-badge">#<?= $r['id'] ?></span></td>
                            <td>
                                <i class="fas fa-gamepad me-2 text-primary"></i>
                                <strong><?= htmlspecialchars($r['nama_barang']) ?></strong>
                            </td>
                            <td>
                                <i class="fas fa-user me-2 text-info"></i>
                                <?= htmlspecialchars($r['nama_pemesan']) ?>
                            </td>
                            <td>
                                <i class="fas fa-phone me-2 text-success"></i>
                                <?= htmlspecialchars($r['nomor_hp']) ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar me-2 text-warning"></i>
                                <?= date('d/m/Y', strtotime($r['tanggal_sewa'])) ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= ucfirst($r['tipe_sewa']) ?>
                                </span>
                            </td>
                            <td>
                                <strong><?= $r['durasi_jam'] ?></strong>
                                <?= $r['tipe_sewa'] == 'jam' ? ' Jam' : ' Hari' ?>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= $r['jumlah'] ?></span>
                            </td>
                            <td class="price-highlight">
                                Rp<?= number_format($r['harga'], 0, ',', '.') ?>
                            </td>
                            <td class="price-highlight">
                                <strong>Rp<?= number_format($r['total_harga'], 0, ',', '.') ?></strong>
                            </td>
                            <td>
                                <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch($r['status']) {
                                        case 'pending':
                                            $statusClass = 'pending';
                                            $statusText = 'Menunggu';
                                            break;
                                        case 'disetujui':
                                            $statusClass = 'approved';
                                            $statusText = 'Disetujui';
                                            break;
                                        case 'ditolak':
                                            $statusClass = 'rejected';
                                            $statusText = 'Ditolak';
                                            break;
                                        case 'dibatalkan':
                                            $statusClass = 'cancelled';
                                            $statusText = 'Dibatalkan';
                                            break;
                                        default:
                                            $statusClass = 'cancelled';
                                            $statusText = 'Unknown';
                                    }
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($r['status'] == 'pending'): ?>
                                    <div class="action-buttons">
                                        <a href="konfirmasi.php?aksi=setujui&id=<?= $r['id'] ?>" 
                                           class="btn-action btn-approve">
                                            <i class="fas fa-check"></i>
                                            Setujui
                                        </a>
                                        <a href="konfirmasi.php?aksi=tolak&id=<?= $r['id'] ?>" 
                                           class="btn-action btn-reject">
                                            <i class="fas fa-times"></i>
                                            Tolak
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Navigation -->
    <div class="text-center">
        <a href="dashboard.php" class="btn btn-primary btn-lg">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Dashboard
        </a>
    </div>
</div>

<script>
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

    // Add hover effects to table rows
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8fafc';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>
</body>
</html>
