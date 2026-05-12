<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WW Barbershop | Service</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="Kembali ke Home">
      <span class="brand__name">WW</span>
      <span class="brand__tag">Barbershop</span>
    </a>

    <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <nav class="site-nav" id="siteNav" aria-label="Navigasi utama">
      <a href="index.php">Home</a>
      <a href="layanan.php">Service</a>
      <a href="galeri.php">Gallery</a>
      <a href="pesan.php">Booking</a>
      <a href="login.php" class="btn nav-login-btn">Login Admin</a>
    </nav>
  </div>
</header>

<main class="page">
  <div class="container">

    <header class="reveal">
      <h1 class="page-title">Service</h1>
      <p class="page-subtitle">
        Pricelist sederhana, jelas, dan mudah dipilih. Kalau mau booking, langsung ke halaman
        <a href="pesan.php">Contact Us</a>.
      </p>
    </header>

    <section class="reveal">
      <div class="table-wrap">
        <table class="price-table" aria-label="Daftar layanan dan harga">
          <thead>
            <tr>
              <th>Jenis Layanan</th>
              <th>Estimasi</th>
              <th>Harga</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Classic Haircut</td>
              <td>30–45 menit</td>
              <td>Rp 60.000</td>
            </tr>
            <tr>
              <td>Skin / Taper Fade</td>
              <td>45–60 menit</td>
              <td>Rp 75.000</td>
            </tr>
            <tr>
              <td>Premium Shaving</td>
              <td>20–30 menit</td>
              <td>Rp 40.000</td>
            </tr>
            <tr>
              <td>Head Massage</td>
              <td>15–20 menit</td>
              <td>Rp 30.000</td>
            </tr>
            <tr>
              <td>Hair Wash + Styling</td>
              <td>15–25 menit</td>
              <td>Rp 25.000</td>
            </tr>
            <tr>
              <td>Hair Coloring</td>
              <td>60–90 menit</td>
              <td>Rp 120.000</td>
            </tr>
          </tbody>
        </table>
      </div>

    </section>

    <section class="reveal" style="margin-top: 18px;">
      <h2 class="page-title" style="margin-bottom: 8px;">Paket Populer</h2>
      <p class="page-subtitle">
        Kombinasi layanan yang sering dipilih pelanggan.
      </p>

      <div class="grid-3">
        <article class="card">
          <img class="card-icon" src="assets/icon-scissors.jpg" alt="Ikon gunting" />
          <h3>Cut + Styling</h3>
          <p>Potong rambut + styling ringan. Cocok untuk tampil rapi tanpa ribet.</p>
        </article>

        <article class="card">
          <img class="card-icon" src="assets/icon-razor.jpg" alt="Ikon razor" />
          <h3>Cut + Shave</h3>
          <p>Potongan bersih + shaving halus. Tampilan lebih fresh dan clean.</p>
        </article>

        <article class="card">
          <img class="card-icon" src="assets/icon-comb.jpg" alt="Ikon sisir" />
          <h3>Full Treatment</h3>
          <p>Haircut + wash + massage singkat. Buat yang ingin all-in dalam 1 sesi.</p>
        </article>
      </div>

      <div style="margin-top: 14px;">
        <a class="btn primary" href="pesan.php">Booking via Contact</a>
        <a class="btn" href="galeri.php">Lihat Gallery</a>
      </div>
    </section>

  </div>
</main>
<footer class="footer">
  <div class="container">
    <small>
      <a href="pesan.php">Booking Sekarang</a> untuk menjadwalkan cukur rambut Anda.
    </small>
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
