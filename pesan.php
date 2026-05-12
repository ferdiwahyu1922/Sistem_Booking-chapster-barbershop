<?php
session_start();
require 'koneksi.php';

$berhasil = false;
$pesan_error = '';

// Proses booking kalau form di submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {

  $nama_pelanggan = trim($_POST['nama']);
  $id_layanan = $_POST['service_id'];
  $tgl_booking = $_POST['tanggal'];
  $jam_booking = $_POST['jam'];
  $status_booking = 'completed'; // di set completed biar langsung masuk ke laporan admin

  // validasi form gak boleh kosong
  if (!empty($nama_pelanggan) && !empty($id_layanan) && !empty($tgl_booking) && !empty($jam_booking)) {
    // simpan data ke database
    $query_insert = $koneksi->prepare("INSERT INTO bookings (customer_name, service_id, booking_date, booking_time, status) VALUES (?, ?, ?, ?, ?)");
    $query_insert->bind_param("sisss", $nama_pelanggan, $id_layanan, $tgl_booking, $jam_booking, $status_booking);
    if ($query_insert->execute()) {
      $berhasil = true;
    } else {
      $pesan_error = "Waduh, error pas nyimpen data booking nih.";
    }
  } else {
    $pesan_error = "Tolong diisi semua kolomnya ya!";
  }
}

// Ambil data layanan buat nampilin dropdown di form
$hasil_layanan = $koneksi->query("SELECT * FROM services");
$data_layanan = [];
if ($hasil_layanan) {
  while ($baris = $hasil_layanan->fetch_assoc()) {
    $data_layanan[] = $baris;
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WW Barbershop | Contact & Booking</title>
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
        <h1 class="page-title">Booking Layanan</h1>
        <p class="page-subtitle">Pesan jadwal cukur Anda atau lihat daftar harga layanan kami di bawah ini.</p>
      </header>

      <!-- Pricelist Section -->
      <section class="reveal" style="margin-bottom: 24px;">
        <article class="card">
          <h2 style="margin-top: 0; color: var(--gold);">Pricelist Layanan</h2>
          <div class="table-wrap">
            <table class="price-table">
              <tbody>
                <tr>
                  <td>Gentleman Haircut (Potong Rambut Dewasa)</td>
                  <td>Rp 35.000</td>
                </tr>
                <tr>
                  <td>Kids Haircut (Potong Rambut Anak)</td>
                  <td>Rp 25.000</td>
                </tr>
                <tr>
                  <td>Classic Shaving (Cukur Kumis & Jenggot)</td>
                  <td>Rp 15.000</td>
                </tr>
                <tr>
                  <td>Hair Wash & Massage (Cuci Rambut + Pijat Kepala)</td>
                  <td>Rp 20.000</td>
                </tr>
                <tr>
                  <td>Hair Coloring (Pewarnaan Rambut - Basic)</td>
                  <td>Rp 80.000</td>
                </tr>
                <tr>
                  <td>Hair Treatment (Creambath / Vitamin)</td>
                  <td>Rp 40.000</td>
                </tr>
              </tbody>
            </table>
          </div>
        </article>
      </section>

      <section class="split reveal">

        <article class="card">
          <h2 style="margin-top: 0;">Profil Kelompok 5</h2>
          <ul class="list">
            <li><strong>Ketua:</strong> Meyka Lucky Nazrulloh — (NPM: 24183207001)</li>
            <li><strong>Anggota 1:</strong> Ronaa Putri Indana Zulfa — (NPM: 24183207003)</li>
            <li><strong>Anggota 2:</strong> Cahya Tsania Asfiati Kholbi — (NPM: 24183207006)</li>
          </ul>

          <hr style="border: none; border-top: 1px solid rgba(212,175,55,.18); margin: 16px 0;" />

          <h3>Info Kontak</h3>
          <p style="margin: 0; color: var(--muted);">
            Lokasi: jalan raya mojarum - Gondang - Tulungagung<br />
            Email: <a href="mailto:wwbarber@gmail.com">wwbarber@gmail.com</a><br />
            WhatsApp:
            <a href="https://wa.me/6285833253383" target="_blank" rel="noopener">
              0853-8325-3383
            </a><br />
            Instagram:
            <a href="https://www.instagram.com/ww.barberr?igsh=MTd6d3B5MHc4Z3Q5eQ%3D%3D&utm_source=qr" target="_blank"
              rel="noopener">
              @WW.BARBERSHOP
            </a><br />
            Maps:
          <div class="map-preview">
            <a href="https://maps.app.goo.gl/diKPhB8dXFuuF9Vz8?g_st=ic" target="_blank" rel="noopener">
              <img src="assets/lokasibarber.jpg" alt="Lokasi WW Barbershop di Google Maps">
              <span class="map-overlay">Buka di Google Maps</span>
            </a>
          </div>

          </p>
        </article>

        <article class="card">
          <h2 style="margin-top: 0;">Kirim Pesan</h2>

          <div id="formMsg" class="form-msg" role="status" aria-live="polite"></div>

            <?php if ($berhasil): ?>
            <div class="success-box"
              style="margin-bottom: 20px; padding: 20px; border: 1px solid var(--gold); border-radius: 8px; background: rgba(212,175,55,.1);">
              <h3 style="color: var(--gold); margin-top:0;">Booking Berhasil! ✅</h3>
              <p style="margin-bottom:0;">Terima kasih, jadwal Anda telah kami terima (status: selesai untuk simulasi
                report).</p>
            </div>
            <?php endif; ?>

            <?php if ($pesan_error): ?>
            <div
              style="margin-bottom: 20px; padding: 15px; border: 1px solid #ffb4b4; border-radius: 8px; background: rgba(255, 77, 77, 0.1); color: #ffb4b4;">
              <?php echo $pesan_error; ?>
            </div>
            <?php endif; ?>

          <form method="POST" action="pesan.php" class="form">

            <div class="field">
              <label for="nama">Nama Lengkap</label>
              <input id="nama" name="nama" type="text" placeholder="Masukkan nama Anda" required autocomplete="name" />
            </div>

            <div class="field">
              <label for="service_id">Pilih Layanan</label>
              <select id="service_id" name="service_id" required>
                <option value="">-- pilih layanan (Pricelist) --</option>
                <?php foreach ($data_layanan as $s): ?>
                  <option value="<?php echo $s['id']; ?>">
                  
                    <?php echo htmlspecialchars($s['name']) . " - Rp " . number_format($s['price'], 0, ',', '.'); ?>
                    </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="field">
              <label for="tanggal">Tanggal Kedatangan</label>
              <input id="tanggal" name="tanggal" type="date" required min="<?php echo date('Y-m-d'); ?>" />
            </div>

            <div class="field">
              <label for="jam">Jam Kedatangan</label>
              <select id="jam" name="jam" required>
                <option value="">-- pilih jam --</option>
                <option value="13:00">13.00 WIB</option>
                <option value="14:00">14.00 WIB</option>
                <option value="15:00">15.00 WIB</option>
                <option value="16:00">16.00 WIB</option>
                <option value="17:00">17.00 WIB</option>
                <option value="18:00">18.00 WIB</option>
                <option value="19:00">19.00 WIB</option>
                <option value="20:00">20.00 WIB</option>
              </select>
            </div>

            <div class="field" style="margin-top: 10px;">
              <button class="btn primary" type="submit" name="submit_booking" style="width: 100%;">Booking
                Sekarang</button>
            </div>

          </form>

        </article>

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