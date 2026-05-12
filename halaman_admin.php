<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Menghitung total pemasukan dari booking yang statusnya 'completed'
$income_query = $koneksi->query("
    SELECT SUM(s.price) AS total_income 
    FROM bookings b 
    JOIN services s ON b.service_id = s.id 
    WHERE b.status = 'completed'
");
$income_data = $income_query->fetch_assoc();
$total_income = $income_data['total_income'] ?? 0;

// query buat ngambil laporan pemasukan per hari
$details_query = $koneksi->query("
    SELECT b.booking_date, COUNT(b.id) AS jumlah_pelanggan, SUM(s.price) AS total_harian 
    FROM bookings b 
    JOIN services s ON b.service_id = s.id 
    WHERE b.status = 'completed'
    GROUP BY b.booking_date
    ORDER BY b.booking_date DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - WW Barbershop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-header {
            margin-bottom: 30px;
        }
        .dashboard-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .dashboard-card {
            background: linear-gradient(180deg, rgba(17,19,26,.85), rgba(15,16,22,.65));
            border: 1px solid rgba(212,175,55,.18);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
            transition: transform .2s ease, border-color .2s ease;
            text-align: center;
        }
        .dashboard-card:hover {
            transform: translateY(-4px);
            border-color: rgba(212,175,55,.45);
        }
        .dashboard-card h3 {
            color: var(--gold);
            margin: 15px 0 10px;
            letter-spacing: .05em;
        }
        .dashboard-card p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 20px;
        }
        .dashboard-icon {
            font-size: 32px;
            color: var(--gold);
            background: rgba(212,175,55,.1);
            width: 64px;
            height: 64px;
            line-height: 64px;
            border-radius: 50%;
            margin: 0 auto;
            border: 1px solid rgba(212,175,55,.3);
        }
    </style>
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="halaman_admin.php">
      <span class="brand__name">WW</span>
      <span class="brand__tag">Admin Area</span>
    </a>
    
    <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    
    <nav class="site-nav" id="siteNav">
      <a href="halaman_admin.php" class="active">Dashboard</a>
      <a href="logout.php" class="btn" style="padding: 5px 15px; margin-left: 10px; border: 1px solid currentColor; border-color: rgba(255, 77, 77, 0.5); color: #ffb4b4;">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
    </nav>
  </div>
</header>

<main class="page">
  <div class="container">
    
    <div class="dashboard-header reveal">
        <h1 class="page-title">Selamat datang, Admin <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p class="page-subtitle">Ini adalah halaman panel kontrol khusus untuk staf dan pemilik barbershop.</p>
    </div>

    <!-- Income Summary -->
    <div class="reveal" style="margin-bottom: 30px;">
        <div class="dashboard-card" style="display: flex; align-items: center; justify-content: space-between; text-align: left; padding: 30px; margin-bottom: 20px;">
            <div>
                <h3 style="margin-top: 0; color: var(--text);">Total Pemasukan (Semua)</h3>
                <p style="margin-bottom: 0;">Dari seluruh reservasi yang selesai</p>
            </div>
            <div style="font-size: 36px; font-weight: bold; color: var(--gold);">
                Rp <?php echo number_format($total_income, 0, ',', '.'); ?>
            </div>
        </div>

        <h3 style="margin-bottom: 12px; color: var(--text);">Laporan Pemasukan Per Hari</h3>
        <div class="table-wrap">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah Pelanggan</th>
                        <th>Total Pemasukan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($details_query->num_rows > 0): ?>
                        <?php while($row = $details_query->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($row['booking_date'])); ?></td>
                                <td><?php echo $row['jumlah_pelanggan']; ?> Orang</td>
                                <td style="color: var(--gold); font-weight: bold;">Rp <?php echo number_format($row['total_harian'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 20px; color: var(--muted);">Belum ada data pemasukan harian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="dashboard-menu reveal">
        <!-- Menu 1 -->
        <div class="dashboard-card">
            <div class="dashboard-icon">✂️</div>
            <h3>Kelola Layanan</h3>
            <p>Tambah, edit, atau hapus daftar layanan potong rambut dan harga.</p>
            <a href="#" class="btn primary">Buka Menu</a>
        </div>

        <!-- Menu 2 -->
        <div class="dashboard-card">
            <div class="dashboard-icon">📅</div>
            <h3>Kelola Booking</h3>
            <p>Lihat jadwal pelanggan, konfirmasi reservasi, atau batalkan pesanan.</p>
            <a href="#" class="btn primary">Buka Menu</a>
        </div>

        <!-- Menu 3 -->
        <div class="dashboard-card">
            <div class="dashboard-icon">👥</div>
            <h3>Daftar Pelanggan</h3>
            <p>Lihat data pelanggan terdaftar dan riwayat kunjungan mereka.</p>
            <a href="#" class="btn primary">Buka Menu</a>
        </div>
    </div>

  </div>
</main>

<script src="script.js"></script>
</body>
</html>
