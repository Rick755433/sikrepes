<?php
include 'koneksi.php';

// Ambil semua data ke array supaya bisa dipakai berkali-kali tanpa masalah pointer
$pemasukan_rs = $conn->query("SELECT * FROM pemasukan ORDER BY id DESC");
$pengeluaran_rs = $conn->query("SELECT * FROM restock ORDER BY id DESC");

$pemasukan = [];
while ($r = $pemasukan_rs->fetch_assoc()) $pemasukan[] = $r;

$pengeluaran = [];
while ($r = $pengeluaran_rs->fetch_assoc()) $pengeluaran[] = $r;

// Hitung total pemasukan
$total_pemasukan = 0;
foreach ($pemasukan as $p) {
    $total_pemasukan += (int)($p['jumlah'] ?? 0);
}

// Hitung total pengeluaran (jumlah * harga)
$total_pengeluaran = 0;
foreach ($pengeluaran as $q) {
    $jumlah = (int)($q['jumlah'] ?? 0);
    $harga  = (int)($q['harga'] ?? 0);
    $total_pengeluaran += $jumlah * $harga;
}

// Hitung saldo, laba bersih, rugi
$saldo = $total_pemasukan - $total_pengeluaran;
$laba_bersih = $saldo > 0 ? $saldo : 0;
$rugi = $saldo < 0 ? abs($saldo) : 0;

// Fungsi bantu format rupiah & ambil deskripsi/keterangan
function fRupiah($n) {
    return 'Rp ' . number_format((int)$n, 0, ',', '.');
}
function getDesc($row) {
    // fallback: keterangan -> deskripsi -> keterangan_lain -> '-'
    if (isset($row['keterangan']) && $row['keterangan'] !== '') return $row['keterangan'];
    if (isset($row['deskripsi']) && $row['deskripsi'] !== '') return $row['deskripsi'];
    if (isset($row['keterangan_lain']) && $row['keterangan_lain'] !== '') return $row['keterangan_lain'];
    return '-';
}

// Jika user klik tombol export
if (isset($_GET['export'])) {
    $type = $_GET['export'];
    $filename = "laporan_keuangan_" . date('Y-m-d');

    if ($type == 'excel') {
        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename={$filename}.xls");
        echo "\xEF\xBB\xBF"; // BOM supaya Excel mengenali UTF-8
    } elseif ($type == 'word') {
        header("Content-Type: application/vnd.ms-word; charset=UTF-8");
        header("Content-Disposition: attachment; filename={$filename}.doc");
    }

    echo "<h3>Laporan Keuangan</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Total Pemasukan</th><td>" . fRupiah($total_pemasukan) . "</td></tr>";
    echo "<tr><th>Total Pengeluaran</th><td>" . fRupiah($total_pengeluaran) . "</td></tr>";
    echo "<tr><th>Saldo Akhir</th><td>" . fRupiah($saldo) . "</td></tr>";
    echo "<tr><th>Laba Bersih</th><td>" . fRupiah($laba_bersih) . "</td></tr>";
    echo "<tr><th>Rugi</th><td>" . fRupiah($rugi) . "</td></tr>";
    echo "</table><br>";

    // Tabel detail pemasukan
    echo "<h4>Detail Pemasukan</h4>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Deskripsi</th><th>Jumlah</th><th>Tanggal</th></tr>";
    foreach ($pemasukan as $p) {
        $desc = htmlspecialchars(getDesc($p));
        $jumlah = (int)($p['jumlah'] ?? 0);
        $tanggal = htmlspecialchars($p['tanggal'] ?? '-');
        $id = htmlspecialchars($p['id'] ?? '-');
        echo "<tr>
                <td>{$id}</td>
                <td>{$desc}</td>
                <td>" . fRupiah($jumlah) . "</td>
                <td>{$tanggal}</td>
              </tr>";
    }
    echo "</table><br>";

    // Tabel detail pengeluaran
    echo "<h4>Detail Pengeluaran (Restock)</h4>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nama Barang</th><th>Jumlah</th><th>Harga Satuan</th><th>Total</th><th>Tanggal</th></tr>";
    foreach ($pengeluaran as $q) {
        $id = htmlspecialchars($q['id'] ?? '-');
        $nama = htmlspecialchars($q['nama_barang'] ?? '-');
        $jumlah = (int)($q['jumlah'] ?? 0);
        $harga = (int)($q['harga'] ?? 0);
        $total = $jumlah * $harga;
        $tanggal = htmlspecialchars($q['tanggal'] ?? '-');
        echo "<tr>
                <td>{$id}</td>
                <td>{$nama}</td>
                <td>{$jumlah}</td>
                <td>" . fRupiah($harga) . "</td>
                <td>" . fRupiah($total) . "</td>
                <td>{$tanggal}</td>
              </tr>";
    }
    echo "</table>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --primary-color: #4f46e5;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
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

        .metric-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--info-color));
        }

        .metric-card.success::before {
            background: linear-gradient(90deg, var(--success-color), #34d399);
        }

        .metric-card.danger::before {
            background: linear-gradient(90deg, var(--danger-color), #f87171);
        }

        .metric-card.warning::before {
            background: linear-gradient(90deg, var(--warning-color), #fbbf24);
        }

        .metric-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 15px;
        }

        .metric-icon.success {
            background: linear-gradient(135deg, var(--success-color), #34d399);
        }

        .metric-icon.danger {
            background: linear-gradient(135deg, var(--danger-color), #f87171);
        }

        .metric-icon.warning {
            background: linear-gradient(135deg, var(--warning-color), #fbbf24);
        }

        .metric-icon.info {
            background: linear-gradient(135deg, var(--info-color), #60a5fa);
        }

        .metric-value {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .metric-label {
            color: #6b7280;
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .chart-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
        }

        .chart-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }

        .chart-header i {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-right: 10px;
        }

        .chart-header h5 {
            margin: 0;
            color: var(--dark-color);
            font-weight: 600;
        }

        .table-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 30px;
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
        }

        .export-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .export-btn {
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            min-width: 140px;
            justify-content: center;
        }

        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }

        .export-btn.excel {
            background: linear-gradient(135deg, var(--success-color), #34d399);
            color: white;
        }

        .export-btn.word {
            background: linear-gradient(135deg, var(--info-color), #60a5fa);
            color: white;
        }

        .export-btn.pdf {
            background: linear-gradient(135deg, var(--danger-color), #f87171);
            color: white;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.success {
            background-color: #dcfce7;
            color: var(--success-color);
        }

        .status-badge.danger {
            background-color: #fee2e2;
            color: var(--danger-color);
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 10px;
                padding: 20px;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .export-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .export-btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
    <?php
    // Siapkan data harian untuk diagram batang (30 hari terakhir)
    $startChart = date('Y-m-d', strtotime('-29 days'));
    $endChart = date('Y-m-d');
    // label tanggal
    $labels = [];
    $ts = strtotime($startChart);
    $te = strtotime($endChart);
    while ($ts <= $te) { $labels[] = date('Y-m-d', $ts); $ts = strtotime('+1 day', $ts); }
    // agregasi pemasukan per tanggal
    $mapIn = [];
    foreach ($pemasukan as $row) {
        $tgl = isset($row['tanggal']) ? $row['tanggal'] : null;
        $val = (int)($row['jumlah'] ?? 0);
        if ($tgl) { $mapIn[$tgl] = ($mapIn[$tgl] ?? 0) + $val; }
    }
    // agregasi pengeluaran per tanggal (jumlah*harga)
    $mapOut = [];
    foreach ($pengeluaran as $row) {
        $tgl = isset($row['tanggal']) ? $row['tanggal'] : null;
        $jumlah = (int)($row['jumlah'] ?? 0);
        $harga = (int)($row['harga'] ?? 0);
        $val = $jumlah * $harga;
        if ($tgl) { $mapOut[$tgl] = ($mapOut[$tgl] ?? 0) + $val; }
    }
    $seriesIn = [];
    $seriesOut = [];
    foreach ($labels as $d) { $seriesIn[] = (int)($mapIn[$d] ?? 0); $seriesOut[] = (int)($mapOut[$d] ?? 0); }
    ?>
</head>
<body>
<div class="main-container">
    <div class="page-header">
        <h1><i class="fas fa-chart-line me-3"></i>Laporan Keuangan</h1>
        <p>Dashboard Analisis Keuangan Komprehensif</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-6 col-lg-3">
            <div class="metric-card success h-100">
                <div class="card-body text-center p-4">
                    <div class="metric-icon success mx-auto">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <div class="metric-value text-success"><?= fRupiah($total_pemasukan) ?></div>
                    <div class="metric-label">Total Pemasukan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric-card danger h-100">
                <div class="card-body text-center p-4">
                    <div class="metric-icon danger mx-auto">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="metric-value text-danger"><?= fRupiah($total_pengeluaran) ?></div>
                    <div class="metric-label">Total Pengeluaran</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric-card <?= $laba_bersih > 0 ? 'success' : 'warning' ?> h-100">
                <div class="card-body text-center p-4">
                    <div class="metric-icon <?= $laba_bersih > 0 ? 'success' : 'warning' ?> mx-auto">
                        <i class="fas fa-<?= $laba_bersih > 0 ? 'smile' : 'frown' ?>"></i>
                    </div>
                    <div class="metric-value <?= $laba_bersih > 0 ? 'text-success' : 'text-warning' ?>"><?= fRupiah($laba_bersih) ?></div>
                    <div class="metric-label">Laba Bersih</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="metric-card <?= $rugi > 0 ? 'danger' : 'info' ?> h-100">
                <div class="card-body text-center p-4">
                    <div class="metric-icon <?= $rugi > 0 ? 'danger' : 'info' ?> mx-auto">
                        <i class="fas fa-<?= $rugi > 0 ? 'exclamation-triangle' : 'check-circle' ?>"></i>
                    </div>
                    <div class="metric-value <?= $rugi > 0 ? 'text-danger' : 'text-info' ?>"><?= fRupiah($rugi) ?></div>
                    <div class="metric-label">Rugi</div>
                </div>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <i class="fas fa-chart-bar"></i>
            <h5>Analisis Tren Keuangan - 30 Hari Terakhir</h5>
        </div>
        <div style="height: 400px;">
            <canvas id="barChart"></canvas>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <i class="fas fa-list-ul"></i>
            <h4>Detail Pemasukan</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Deskripsi</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pemasukan as $p): 
                    $desc = htmlspecialchars(getDesc($p));
                    $jumlah = (int)($p['jumlah'] ?? 0);
                    $tanggal = htmlspecialchars($p['tanggal'] ?? '-');
                    $id = htmlspecialchars($p['id'] ?? '-');
                ?>
                    <tr>
                        <td><span class="badge bg-primary"><?= $id ?></span></td>
                        <td><i class="fas fa-file-invoice-dollar me-2 text-success"></i><?= $desc ?></td>
                        <td><strong class="text-success"><?= fRupiah($jumlah) ?></strong></td>
                        <td><i class="fas fa-calendar me-2 text-muted"></i><?= $tanggal ?></td>
                        <td><span class="status-badge success">Diterima</span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <i class="fas fa-shopping-cart"></i>
            <h4>Detail Pengeluaran (Restock)</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pengeluaran as $q):
                    $id = htmlspecialchars($q['id'] ?? '-');
                    $nama = htmlspecialchars($q['nama_barang'] ?? '-');
                    $jumlah = (int)($q['jumlah'] ?? 0);
                    $harga = (int)($q['harga'] ?? 0);
                    $total = $jumlah * $harga;
                    $tanggal = htmlspecialchars($q['tanggal'] ?? '-');
                ?>
                    <tr>
                        <td><span class="badge bg-warning"><?= $id ?></span></td>
                        <td><i class="fas fa-box me-2 text-info"></i><?= $nama ?></td>
                        <td><span class="badge bg-secondary"><?= $jumlah ?></span></td>
                        <td><strong class="text-info"><?= fRupiah($harga) ?></strong></td>
                        <td><strong class="text-danger"><?= fRupiah($total) ?></strong></td>
                        <td><i class="fas fa-calendar me-2 text-muted"></i><?= $tanggal ?></td>
                        <td><span class="status-badge danger">Dibayar</span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="export-buttons">
        <a href="?export=excel" class="export-btn excel">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>
        <a href="?export=word" class="export-btn word">
            <i class="fas fa-file-word"></i>
            Export Word
        </a>
        <a href="export_pdf.php" class="export-btn pdf">
            <i class="fas fa-file-pdf"></i>
            Cetak PDF
        </a>
    </div>
</div>

<script>
(function(){
    var ctx = document.getElementById('barChart');
    if (!ctx) return;
    
    var labels = <?= json_encode($labels) ?>;
    var pemasukan = <?= json_encode($seriesIn) ?>;
    var pengeluaran = <?= json_encode($seriesOut) ?>;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: pemasukan,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaran,
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderColor: 'rgba(239, 68, 68, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 14,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxRotation: 45,
                        minRotation: 45
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            }
        }
    });
})();
</script>
</body>
</html>
