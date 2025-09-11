<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Handle search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$whereClause = '';
if (!empty($search)) {
    $whereClause = "WHERE nama LIKE '%$search%' OR kontak LIKE '%$search%' OR catatan LIKE '%$search%'";
}

// Get total records for pagination
$countQuery = "SELECT COUNT(*) as total FROM pelanggan $whereClause";
$countResult = $conn->query($countQuery);
$totalRecords = $countResult->fetch_assoc()['total'];

// Pagination
$recordsPerPage = 10;
$totalPages = ceil($totalRecords / $recordsPerPage);
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$currentPage = max(1, min($currentPage, $totalPages));
$offset = ($currentPage - 1) * $recordsPerPage;

// Get customer data with pagination
$query = "SELECT * FROM pelanggan $whereClause ORDER BY id_pelanggan DESC LIMIT $recordsPerPage OFFSET $offset";
$result = $conn->query($query);

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $deleteQuery = "DELETE FROM pelanggan WHERE id_pelanggan = $id";
    if ($conn->query($deleteQuery)) {
        header("Location: jadwal.php?success=1");
        exit;
    } else {
        $error = "Gagal menghapus data pelanggan";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - RentalStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        
        .main-container {
            padding: 32px 16px;
        }
        
        .page-header {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }
        
        .data-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            overflow: hidden;
        }
        
        .table-custom {
            background: transparent;
            color: var(--text);
        }
        
        .table-custom th {
            background: var(--glass);
            border-color: var(--glass-border);
            color: var(--text);
            font-weight: 600;
        }
        
        .table-custom td {
            border-color: var(--glass-border);
            vertical-align: middle;
        }
        
        .table-custom tbody tr:hover {
            background: rgba(79, 70, 229, 0.1);
        }
        
        .btn-custom {
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            border: 1px solid var(--primary);
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: #3730a3;
            border-color: #3730a3;
            transform: translateY(-2px);
        }
        
        .btn-danger-custom {
            background: var(--danger);
            border: 1px solid var(--danger);
            color: white;
        }
        
        .btn-danger-custom:hover {
            background: #dc2626;
            border-color: #dc2626;
            transform: translateY(-2px);
        }
        
        .search-box {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text);
        }
        
        .search-box:focus {
            background: var(--glass);
            border-color: var(--primary);
            color: var(--text);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }
        
        .search-box::placeholder {
            color: var(--muted);
        }
        
        .pagination-custom .page-link {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            color: var(--text);
        }
        
        .pagination-custom .page-link:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        
        .pagination-custom .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }
        
        .stats-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 18px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent);
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }
        
        .alert-custom {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            color: var(--text);
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark topbar">
        <div class="container-fluid">
            <a class="navbar-brand brand" href="dashboard.php">
                <i class="fas fa-users me-2"></i>Data Pelanggan
            </a>
            <div class="d-flex align-items-center gap-2">
                <span class="navbar-text me-2">👋 Halo, <?= $_SESSION['username']; ?></span>
                <a href="dashboard.php" class="btn btn-sm btn-primary-custom btn-custom me-2">
                    <i class="fas fa-arrow-left me-1"></i>Dashboard
                </a>
                <a href="logout.php" class="btn btn-sm btn-danger-custom btn-custom">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container main-container">
        <!-- Success/Error Messages -->
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Data pelanggan berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-2">
                        <i class="fas fa-users me-2" style="color: var(--accent);"></i>
                        Data Pelanggan
                    </h2>
                    <p class="text-muted mb-0">Kelola data pelanggan dan informasi kontak</p>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="dashboard.php" class="btn btn-primary-custom btn-custom">
                            <i class="fas fa-plus me-1"></i>Tambah Pelanggan
                        </a>
                        <a href="export_pdf.php?type=pelanggan" class="btn btn-success btn-custom">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?= $totalRecords; ?></div>
                    <div class="text-muted">Total Pelanggan</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?= $totalPages; ?></div>
                    <div class="text-muted">Total Halaman</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?= $currentPage; ?></div>
                    <div class="text-muted">Halaman Aktif</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number"><?= $recordsPerPage; ?></div>
                    <div class="text-muted">Per Halaman</div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="data-card mb-4">
            <div class="p-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text" style="background: var(--glass); border-color: var(--glass-border); color: var(--text);">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" name="search" class="form-control search-box" 
                                   placeholder="Cari berdasarkan nama, kontak, atau catatan..." 
                                   value="<?= htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-custom btn-custom">
                                <i class="fas fa-search me-1"></i>Cari
                            </button>
                            <?php if (!empty($search)): ?>
                                <a href="jadwal.php" class="btn btn-secondary btn-custom">
                                    <i class="fas fa-times me-1"></i>Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="data-card">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Nama Pelanggan</th>
                                <th width="20%">Kontak</th>
                                <th width="35%">Catatan</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
                            while ($row = $result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($row['nama']); ?></div>
                                        <small class="text-muted">ID: <?= $row['id_pelanggan']; ?></small>
                                    </td>
                                    <td>
                                        <i class="fas fa-phone me-1"></i>
                                        <?= htmlspecialchars($row['kontak']); ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['catatan'])): ?>
                                            <div class="text-truncate" style="max-width: 300px;" title="<?= htmlspecialchars($row['catatan']); ?>">
                                                <?= htmlspecialchars($row['catatan']); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-sm btn-primary-custom btn-custom" 
                                                    onclick="viewCustomer(<?= $row['id_pelanggan']; ?>)"
                                                    title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning btn-custom" 
                                                    onclick="editCustomer(<?= $row['id_pelanggan']; ?>)"
                                                    title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger-custom btn-custom" 
                                                    onclick="deleteCustomer(<?= $row['id_pelanggan']; ?>, '<?= htmlspecialchars($row['nama']); ?>')"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            $no++;
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="p-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-custom justify-content-center">
                                <?php if ($currentPage > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $currentPage - 1; ?>&search=<?= urlencode($search); ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($totalPages, $currentPage + 2);
                                
                                for ($i = $startPage; $i <= $endPage; $i++):
                                ?>
                                    <li class="page-item <?= $i == $currentPage ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>">
                                            <?= $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $currentPage + 1; ?>&search=<?= urlencode($search); ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-users fa-3x mb-3" style="color: var(--muted);"></i>
                    <h5>Tidak ada data pelanggan</h5>
                    <p class="text-muted">
                        <?php if (!empty($search)): ?>
                            Tidak ditemukan pelanggan dengan kata kunci "<?= htmlspecialchars($search); ?>"
                        <?php else: ?>
                            Belum ada data pelanggan yang tersimpan
                        <?php endif; ?>
                    </p>
                    <?php if (empty($search)): ?>
                        <a href="dashboard.php" class="btn btn-primary-custom btn-custom">
                            <i class="fas fa-plus me-1"></i>Tambah Pelanggan Pertama
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Customer Detail Modal -->
    <div class="modal fade" id="customerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: var(--bg2); border: 1px solid var(--glass-border);">
                <div class="modal-header" style="border-bottom: 1px solid var(--glass-border);">
                    <h5 class="modal-title" style="color: var(--text);">
                        <i class="fas fa-user me-2"></i>Detail Pelanggan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(1);"></button>
                </div>
                <div class="modal-body" id="customerDetail" style="color: var(--text);">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewCustomer(id) {
            // In a real application, you would fetch customer details via AJAX
            document.getElementById('customerDetail').innerHTML = `
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin fa-2x mb-3"></i>
                    <p>Memuat detail pelanggan...</p>
                </div>
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('customerModal'));
            modal.show();
            
            // Simulate loading (replace with actual AJAX call)
            setTimeout(() => {
                document.getElementById('customerDetail').innerHTML = `
                    <div class="row">
                        <div class="col-12">
                            <h6><i class="fas fa-id-card me-2"></i>ID Pelanggan</h6>
                            <p class="text-muted">${id}</p>
                            
                            <h6><i class="fas fa-user me-2"></i>Nama</h6>
                            <p class="text-muted">Data akan dimuat dari database</p>
                            
                            <h6><i class="fas fa-phone me-2"></i>Kontak</h6>
                            <p class="text-muted">Data akan dimuat dari database</p>
                            
                            <h6><i class="fas fa-sticky-note me-2"></i>Catatan</h6>
                            <p class="text-muted">Data akan dimuat dari database</p>
                        </div>
                    </div>
                `;
            }, 1000);
        }
        
        function editCustomer(id) {
            // Redirect to edit page or show edit modal
            window.location.href = `edit_pelanggan.php?id=${id}`;
        }
        
        function deleteCustomer(id, name) {
            if (confirm(`Apakah Anda yakin ingin menghapus pelanggan "${name}"?`)) {
                window.location.href = `?action=delete&id=${id}`;
            }
        }
    </script>
</body>
</html>

