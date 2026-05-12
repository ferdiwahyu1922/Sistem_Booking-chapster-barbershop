<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - WW Barbershop</title>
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
    <a class="brand" href="index.php">
      <span class="brand__name">WW</span>
      <span class="brand__tag">Customer Area</span>
    </a>
    
    <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    
    <nav class="site-nav" id="siteNav">
      <a href="halaman_user.php" class="active">Dashboard</a>
      <a href="index.php">Home</a>
      <a href="logout.php" class="btn" style="padding: 5px 15px; margin-left: 10px; border: 1px solid currentColor; border-color: rgba(255, 77, 77, 0.5); color: #ffb4b4;">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
    </nav>
  </div>
</header>

<main class="page">
  <div class="container">
    
    <div class="dashboard-header reveal">
        <h1 class="page-title">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p class="page-subtitle">Selamat datang di member area WW Barbershop. Di sini Anda dapat melihat jadwal dan mengelola reservasi Anda.</p>
    </div>

    <div class="dashboard-menu reveal">
        <!-- Menu 1 -->
        <div class="dashboard-card">
            <div class="dashboard-icon">🗓️</div>
            <h3>Booking Jadwal Baru</h3>
            <p>Pesan jadwal cukur Anda dengan mudah tanpa perlu antri lama di tempat.</p>
            <a href="pesan.php" class="btn primary">Booking Sekarang</a>
        </div>

        <!-- Menu 2 -->
        <div class="dashboard-card">
            <div class="dashboard-icon">🕒</div>
            <h3>Riwayat Booking</h3>
            <p>Lihat status reservasi Anda yang sedang berjalan atau riwayat cukur Anda.</p>
            <a href="#" class="btn">Lihat Riwayat</a>
        </div>

        <!-- Menu 3 -->
        <div class="dashboard-card">
            <div class="dashboard-icon">⚙️</div>
            <h3>Edit Profil</h3>
            <p>Perbarui informasi akun Anda seperti nama, email, atau password.</p>
            <a href="#" class="btn">Pengaturan</a>
        </div>
    </div>

  </div>
</main>

<script src="script.js"></script>
</body>
</html>
