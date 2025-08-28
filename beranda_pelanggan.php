<?php
session_start();

// Jika sudah login sebagai pelanggan, arahkan ke halaman katalog pelanggan
if (isset($_SESSION['username']) && isset($_SESSION['role']) && $_SESSION['role'] === 'pelanggan') {
    header("Location: cek_login.php");
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rental PS - Masuk Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; }
  </style>
  <script>
    // Mengurangi flash warna pada tombol di mobile
    try { document.addEventListener('touchstart', function(){}, {passive: true}); } catch(e){}
  </script>
  <meta name="color-scheme" content="light dark" />
  <meta name="theme-color" content="#0ea5e9" />
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
  <!-- Navbar Sederhana -->
  <header class="w-full">
    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-2">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white font-extrabold shadow-sm">PS</span>
        <span class="text-xl font-extrabold tracking-tight text-gray-800">Rental<span class="text-blue-600">Station</span></span>
      </a>
      <a href="index.php" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Beranda</a>
    </div>
  </header>

  <!-- Grid Hero + Kartu Login -->
  <main class="max-w-7xl mx-auto px-6 py-8 md:py-14">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
      <!-- Kolom Kiri: Hero -->
      <section class="relative">
        <div class="absolute -inset-6 -z-10 bg-gradient-to-tr from-blue-200/50 to-indigo-200/40 blur-3xl rounded-3xl"></div>
        <h1 class="text-4xl md:text-5xl font-extrabold leading-tight text-gray-900">
          Sewa PlayStation Mudah <span class="text-blue-600">Harga Bersahabat</span>
        </h1>
        <p class="mt-4 text-gray-600 text-lg md:text-xl">Pilih PS favoritmu, tentukan durasi, dan nikmati pengalaman gaming tanpa ribet. Cocok untuk acara, weekend seru, atau mabar di rumah!</p>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="p-4 rounded-2xl bg-white shadow-sm border border-gray-100">
            <div class="text-2xl">🎮</div>
            <p class="mt-2 font-semibold text-gray-800">Unit Bersih & Terawat</p>
            <p class="text-sm text-gray-500">PS4, PS5, dan aksesoris lengkap siap dipakai.</p>
          </div>
          <div class="p-4 rounded-2xl bg-white shadow-sm border border-gray-100">
            <div class="text-2xl">⚡</div>
            <p class="mt-2 font-semibold text-gray-800">Proses Cepat</p>
            <p class="text-sm text-gray-500">Pesan online, kami siapkan sesuai jadwal.</p>
          </div>
          <div class="p-4 rounded-2xl bg-white shadow-sm border border-gray-100">
            <div class="text-2xl">🛡️</div>
            <p class="mt-2 font-semibold text-gray-800">Aman & Terpercaya</p>
            <p class="text-sm text-gray-500">Transaksi aman, dukungan ramah.</p>
          </div>
          <div class="p-4 rounded-2xl bg-white shadow-sm border border-gray-100">
            <div class="text-2xl">💸</div>
            <p class="mt-2 font-semibold text-gray-800">Harga Transparan</p>
            <p class="text-sm text-gray-500">Tanpa biaya tersembunyi. Jelas dari awal.</p>
          </div>
        </div>

        <div class="mt-7 flex flex-wrap gap-3">
          <a href="index.php" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 transition">
            Jelajahi Unit
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
          </a>
          <a href="pemesanan.php" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-800 font-semibold shadow-sm hover:bg-gray-50 transition">Buat Pemesanan</a>
        </div>
      </section>

      <!-- Kolom Kanan: Kartu Login -->
      <section>
        <div class="bg-white/90 backdrop-blur rounded-2xl shadow-xl border border-gray-100 p-8 md:p-9">
          <div class="text-center mb-6">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 text-white font-extrabold shadow-sm">PS</span>
            <h2 class="mt-3 text-2xl font-extrabold text-gray-900">Masuk Pelanggan</h2>
            <p class="text-sm text-gray-500">Gunakan akunmu untuk membuat dan memantau pemesanan</p>
          </div>

          <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg mb-4 text-sm">
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <form action="cek_login.php" method="POST" class="space-y-5">
            <div>
              <label class="block text-gray-700 mb-1 font-medium" for="username">Username</label>
              <input type="text" name="username" id="username" required
                     class="w-full px-4 py-2.5 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div>
              <label class="block text-gray-700 mb-1 font-medium" for="password">Password</label>
              <input type="password" name="password" id="password" required
                     class="w-full px-4 py-2.5 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <input type="hidden" name="role" value="pelanggan" />

            <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition shadow">
              Masuk
            </button>
          </form>

          <p class="mt-6 text-sm text-center text-gray-500">Belum punya akun? <a href="mbuh.php" class="text-blue-600 hover:underline font-semibold">Daftar di sini</a></p>

          <div class="mt-6 text-center">
            <a href="index.php" class="text-xs text-gray-400 hover:text-gray-500">Kembali ke Beranda</a>
          </div>
        </div>
      </section>
    </div>
  </main>

  <footer class="mt-10 pb-8 text-center text-xs text-gray-400">
    &copy; <?= date('Y'); ?> RentalStation. Semua hak dilindungi.
  </footer>
</body>
</html>
