<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang   = $_POST['nama_barang'];
    $nama_pemesan  = $_POST['nama_pemesan'];
    $nomor_hp      = $_POST['nomor_hp'];
    $tanggal_sewa  = $_POST['tanggal_sewa'];
    $jumlah        = (int) $_POST['jumlah'];
    $tipe_sewa     = $_POST['tipe_sewa']; // 'jam' atau 'hari'
    $durasi        = (int) $_POST['durasi'];
    $catatan       = $_POST['catatan'];
    $username      = $_SESSION['username']; // dari sesi login

    // Ambil stok & harga barang dari tabel restock berdasarkan ID
    $restockData = $conn->query("SELECT id, nama_barang, jumlah, harga FROM restock WHERE id = $nama_barang")->fetch_assoc();

    if ($restockData && $restockData['jumlah'] >= $jumlah) {
        // Hitung total harga
        if ($tipe_sewa == 'jam') {
            $total_harga = $restockData['harga'] * $jumlah * $durasi;
        } else { // per hari
            $total_harga = ($restockData['harga'] * 24) * $jumlah * $durasi;
        }

        // Simpan ke pemesanan
        $conn->query("
            INSERT INTO pemesanan 
            (nama_barang, nama_pemesan, nomor_hp, tanggal_sewa, durasi_jam, tipe_sewa, jumlah, catatan, status, total_harga, username)
            VALUES 
            ('$restockData[nama_barang]', 
            '$nama_pemesan', '$nomor_hp', '$tanggal_sewa', $durasi, '$tipe_sewa', $jumlah, '$catatan', 'pending', $total_harga, '$username')
        ");

        // Kurangi stok di tabel restock
        $conn->query("UPDATE restock SET jumlah = jumlah - $jumlah WHERE id = $nama_barang");

        $success = "Pemesanan berhasil! Total harga: Rp" . number_format($total_harga, 0, ',', '.');
    } else {
        $error = "Stok tidak mencukupi untuk pemesanan ini.";
    }
}

// Ambil daftar barang dari tabel restock
$restockList = $conn->query("SELECT id, nama_barang, jumlah, harga FROM restock WHERE jumlah > 0 ORDER BY nama_barang");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - Rental PS</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* 3D Background Container */
        .background-3d {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            perspective: 1000px;
        }

        /* 3D Floating Elements */
        .floating-3d {
            position: absolute;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
        }

        .cube-3d {
            position: absolute;
            width: 60px;
            height: 60px;
            transform-style: preserve-3d;
            animation: float3d 8s ease-in-out infinite;
        }

        .cube-3d:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .cube-3d:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .cube-3d:nth-child(3) {
            bottom: 30%;
            left: 20%;
            animation-delay: 4s;
        }

        .cube-3d:nth-child(4) {
            top: 40%;
            left: 60%;
            animation-delay: 1s;
        }

        .cube-3d:nth-child(5) {
            top: 80%;
            right: 30%;
            animation-delay: 3s;
        }

        .cube-3d:nth-child(6) {
            bottom: 60%;
            right: 60%;
            animation-delay: 5s;
        }

        .cube-face {
            position: absolute;
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .cube-face.front { transform: rotateY(0deg) translateZ(30px); }
        .cube-face.back { transform: rotateY(180deg) translateZ(30px); }
        .cube-face.right { transform: rotateY(90deg) translateZ(30px); }
        .cube-face.left { transform: rotateY(-90deg) translateZ(30px); }
        .cube-face.top { transform: rotateX(90deg) translateZ(30px); }
        .cube-face.bottom { transform: rotateX(-90deg) translateZ(30px); }

        @keyframes float3d {
            0%, 100% { 
                transform: translateY(0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg); 
            }
            25% { 
                transform: translateY(-20px) rotateX(90deg) rotateY(45deg) rotateZ(45deg); 
            }
            50% { 
                transform: translateY(-40px) rotateX(180deg) rotateY(90deg) rotateZ(90deg); 
            }
            75% { 
                transform: translateY(-20px) rotateX(270deg) rotateY(135deg) rotateZ(135deg); 
            }
        }

        /* Main Container */
        .main-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Form Container */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 600px;
            position: relative;
            overflow: hidden;
            transform: translateY(20px);
            animation: slideUp 0.8s ease-out forwards;
        }

        @keyframes slideUp {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--success-color), var(--accent-color), var(--primary-color));
            animation: gradientMove 3s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Header Section */
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--success-color), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .form-header h1 {
            color: var(--dark-color);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-header p {
            color: #6b7280;
            font-size: 1rem;
            margin: 0;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group .input-wrapper {
            position: relative;
        }

        .form-group .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            position: relative;
            z-index: 1;
        }

        .form-group textarea {
            padding-left: 15px;
            resize: vertical;
            min-height: 100px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
            transform: translateY(-2px);
        }

        .form-group input:focus + i,
        .form-group select:focus + i {
            color: var(--primary-color);
        }

        /* Row Layout for Side-by-Side Fields */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--success-color), var(--primary-color));
            border: none;
            border-radius: 15px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: white;
            text-decoration: none;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        /* Price Preview */
        .price-preview {
            background: linear-gradient(135deg, var(--success-color), #34d399);
            color: white;
            padding: 15px 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 25px;
            display: none;
        }

        .price-preview.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Stock Warning */
        .stock-warning {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: var(--warning-color);
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-top: 5px;
            display: none;
        }

        .stock-warning.show {
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-container {
                padding: 30px 25px;
                margin: 20px;
            }
            
            .form-header h1 {
                font-size: 1.8rem;
            }
            
            .cube-3d {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 25px 20px;
            }
            
            .form-header .logo {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
            
            .form-header h1 {
                font-size: 1.5rem;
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
    <!-- 3D Background -->
    <div class="background-3d">
        <div class="floating-3d">
            <div class="cube-3d">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="cube-3d">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="cube-3d">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="cube-3d">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="cube-3d">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="cube-3d">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="form-container">
            <!-- Header -->
            <div class="form-header">
                <div class="logo">
                    <i class="fas fa-gamepad"></i>
                </div>
                <h1>Form Pemesanan</h1>
                <p>Isi form untuk memesan PS</p>
            </div>

            <!-- Alerts -->
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $success ?>
                </div>
            <?php elseif (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- Price Preview -->
            <div class="price-preview" id="pricePreview">
                <h5 class="mb-2">Estimasi Harga</h5>
                <div id="priceValue">Rp 0</div>
            </div>

            <!-- Order Form -->
            <form method="POST" id="orderForm">
                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <div class="input-wrapper">
                        <select name="nama_barang" id="nama_barang" class="form-select" required>
                            <option value="">Pilih Barang</option>
                            <?php while ($r = $restockList->fetch_assoc()): ?>
                                <option value="<?= $r['id'] ?>" 
                                        data-harga="<?= $r['harga'] ?>" 
                                        data-stok="<?= $r['jumlah'] ?>">
                                    <?= htmlspecialchars($r['nama_barang']) ?> - 
                                    Rp<?= number_format($r['harga'], 0, ',', '.') ?> 
                                    (Stok: <?= $r['jumlah'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <div class="stock-warning" id="stockWarning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Stok tersisa: <span id="remainingStock">0</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <div class="input-wrapper">
                            <input type="number" id="jumlah" name="jumlah" min="1" required>
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="tipe_sewa">Tipe Sewa</label>
                        <div class="input-wrapper">
                            <select name="tipe_sewa" id="tipe_sewa" required>
                                <option value="">Pilih</option>
                                <option value="jam">Per Jam</option>
                                <option value="hari">Per Hari</option>
                            </select>
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="durasi">Durasi</label>
                        <div class="input-wrapper">
                            <input type="number" id="durasi" name="durasi" min="1" required>
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_sewa">Tanggal Sewa</label>
                        <div class="input-wrapper">
                            <input type="date" id="tanggal_sewa" name="tanggal_sewa" required>
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_pemesan">Nama Pemesan</label>
                        <div class="input-wrapper">
                            <input type="text" id="nama_pemesan" name="nama_pemesan" required>
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="nomor_hp">Nomor HP</label>
                        <div class="input-wrapper">
                            <input type="tel" id="nomor_hp" name="nomor_hp" required>
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan</label>
                    <textarea name="catatan" id="catatan" rows="3" placeholder="Tambahkan catatan khusus jika ada..."></textarea>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <span class="btn-text">
                        <i class="fas fa-paper-plane me-2"></i>
                        Kirim Pemesanan
                    </span>
                    <i class="fas fa-spinner loading"></i>
                </button>

                <div class="text-center">
                    <a href="index.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Price calculation and preview
        function calculatePrice() {
            const barangSelect = document.getElementById('nama_barang');
            const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
            const tipeSewa = document.getElementById('tipe_sewa').value;
            const durasi = parseInt(document.getElementById('durasi').value) || 0;
            
            if (barangSelect.value && jumlah && tipeSewa && durasi) {
                const selectedOption = barangSelect.options[barangSelect.selectedIndex];
                const harga = parseInt(selectedOption.dataset.harga);
                
                let totalHarga;
                if (tipeSewa === 'jam') {
                    totalHarga = harga * jumlah * durasi;
                } else {
                    totalHarga = (harga * 24) * jumlah * durasi;
                }
                
                document.getElementById('priceValue').textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
                document.getElementById('pricePreview').classList.add('show');
            } else {
                document.getElementById('pricePreview').classList.remove('show');
            }
        }

        // Stock validation and warning
        function checkStock() {
            const barangSelect = document.getElementById('nama_barang');
            const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
            const stockWarning = document.getElementById('stockWarning');
            const remainingStockSpan = document.getElementById('remainingStock');
            
            if (barangSelect.value && jumlah > 0) {
                const selectedOption = barangSelect.options[barangSelect.selectedIndex];
                const stok = parseInt(selectedOption.dataset.stok);
                const remainingStock = stok - jumlah;
                
                if (remainingStock < 0) {
                    stockWarning.style.background = 'linear-gradient(135deg, #fee2e2, #fecaca)';
                    stockWarning.style.color = 'var(--danger-color)';
                    remainingStockSpan.textContent = '0 (Stok tidak mencukupi)';
                    stockWarning.classList.add('show');
                } else if (remainingStock <= 2) {
                    stockWarning.style.background = 'linear-gradient(135deg, #fef3c7, #fde68a)';
                    stockWarning.style.color = 'var(--warning-color)';
                    remainingStockSpan.textContent = remainingStock;
                    stockWarning.classList.add('show');
                } else {
                    stockWarning.classList.remove('show');
                }
            } else {
                stockWarning.classList.remove('show');
            }
        }

        // Add event listeners for price calculation and stock checking
        document.getElementById('nama_barang').addEventListener('change', function() {
            calculatePrice();
            checkStock();
        });
        document.getElementById('jumlah').addEventListener('input', function() {
            calculatePrice();
            checkStock();
        });
        document.getElementById('tipe_sewa').addEventListener('change', calculatePrice);
        document.getElementById('durasi').addEventListener('input', calculatePrice);

        // Form submission handling
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const btnText = submitBtn.querySelector('.btn-text');
            const loading = submitBtn.querySelector('.loading');
            
            // Show loading state
            btnText.style.display = 'none';
            loading.classList.add('active');
            submitBtn.disabled = true;
        });

        // Input focus effects
        document.querySelectorAll('.form-group input, .form-group select, .form-group textarea').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'scale(1)';
            });
        });

        // 3D background interaction
        document.addEventListener('mousemove', function(e) {
            const cubes = document.querySelectorAll('.cube-3d');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            cubes.forEach((cube, index) => {
                const speed = (index + 1) * 0.3;
                cube.style.transform = `translate(${x * speed * 30}px, ${y * speed * 30}px) rotateX(${y * 45}deg) rotateY(${x * 45}deg)`;
            });
        });

        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tanggal_sewa').min = today;
    </script>
</body>
</html>
