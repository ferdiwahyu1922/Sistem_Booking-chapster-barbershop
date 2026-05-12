<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WW Barbershop | Home</title>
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

    <section class="hero reveal">
      <div>
        <h1 class="hero-title">Grooming for Gentlemen</h1>
        <p class="hero-text">
          Selamat datang di <strong> WW Barbershop</strong>. Kami memadukan teknik cukur tradisional dengan
          gaya modern yang rapi, bersih, dan berkelas.
        </p>

        <div class="hero-actions">
          <a class="btn primary" href="layanan.php">Lihat Service</a>
          <a class="btn" href="pesan.php">Booking Sekarang</a>
          <a class="btn" href="#lokasi">Lihat Lokasi</a>
        </div>

        <p class="small-note">
          Jam buka: <strong>13.00 – 21.00 WIB</strong> &nbsp;•&nbsp;
          Instagram: <a href="https://www.instagram.com/ww.barberr?igsh=MTd6d3B5MHc4Z3Q5eQ%3D%3D&utm_source=qr" target="_blank" rel="noopener">@WW.BARBERSHOP</a>
        </p>
      </div>

      <figure class="hero-figure">
        <img src="assets/wwbarber.jpeg" alt="Ilustrasi WW barbershop" />
      </figure>
    </section>

    <section class="reveal" style="margin-top: 18px;">
      <h2 class="page-title" style="margin-bottom: 8px;">Kenapa WW Barbershop?</h2>
      <p class="page-subtitle">
        Simpel, fokus pada detail. Kami jaga potongan tetap presisi dan nyaman untuk kamu.
      </p>

      <div class="grid-3">
        <a href="pesan.php" style="text-decoration: none; color: inherit; display: block;">
          <article class="card" style="transition: transform 0.2s ease, border-color 0.2s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.borderColor='var(--gold)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(212,175,55,.18)';">
            <img class="card-icon" src="assets/icon-scissors.jpg" alt="Ikon gunting" />
            <h3 style="color: var(--gold);">Potongan Presisi</h3>
            <p>Mulai dari classic hingga modern style. Rapi dari depan sampai detail bagian belakang.</p>
            <div style="margin-top: 15px; color: var(--gold); font-size: 14px; font-weight: 600;">Booking Sekarang ➔</div>
          </article>
        </a>

        <a href="pesan.php" style="text-decoration: none; color: inherit; display: block;">
          <article class="card" style="transition: transform 0.2s ease, border-color 0.2s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.borderColor='var(--gold)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(212,175,55,.18)';">
            <img class="card-icon" src="assets/icon-razor.jpg" alt="Ikon razor" />
            <h3 style="color: var(--gold);">Shaving Bersih</h3>
            <p>Teknik shaving yang halus dengan sentuhan hangat, tetap aman dan nyaman untuk kulit.</p>
            <div style="margin-top: 15px; color: var(--gold); font-size: 14px; font-weight: 600;">Booking Sekarang ➔</div>
          </article>
        </a>

        <a href="pesan.php" style="text-decoration: none; color: inherit; display: block;">
          <article class="card" style="transition: transform 0.2s ease, border-color 0.2s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.borderColor='var(--gold)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(212,175,55,.18)';">
            <img class="card-icon" src="assets/icon-comb.jpg" alt="Ikon sisir" />
            <h3 style="color: var(--gold);">Styling Ringkas</h3>
            <p>Rekomendasi produk dan cara styling singkat biar gampang kamu ulang di rumah.</p>
            <div style="margin-top: 15px; color: var(--gold); font-size: 14px; font-weight: 600;">Booking Sekarang ➔</div>
          </article>
        </a>
      </div>
    </section>

    <section id="lokasi" class="reveal" style="margin-top: 18px;">
      <h2 class="page-title" style="margin-bottom: 8px;">Lokasi & Kontak</h2>
      
      <div class="card">
        <h2 style="margin-top: 0;">Profil Kelompok 5</h2>
        <ul class="list" style="padding-left: 20px; line-height: 1.8;">
          <li><strong>Ketua:</strong> Meyka Lucky Nazrulloh — (NPM: 24183207001)</li>
          <li><strong>Anggota 1:</strong> Ronaa Putri Indana Zulfa — (NPM: 24183207003)</li>
          <li><strong>Anggota 2:</strong> Cahya Tsania Asfiati Kholbi — (NPM: 24183207006)</li>
        </ul>

        <hr style="border: none; border-top: 1px solid rgba(212,175,55,.18); margin: 20px 0;" />

        <h3 style="margin-top: 0;">Info Kontak</h3>
        <p style="margin: 0; color: var(--text); line-height: 1.8;">
          Lokasi: jalan raya mojarum - Gondang - Tulungagung<br />
          Email: <a href="mailto:wwbarber@gmail.com" style="color: var(--muted); text-decoration: none;">wwbarber@gmail.com</a><br />
          WhatsApp: 
          <a href="https://wa.me/6285833253383" target="_blank" rel="noopener" style="color: var(--muted); text-decoration: none;">
            0853-8325-3383
          </a><br />
          Instagram: 
          <a href="https://www.instagram.com/ww.barberr?igsh=MTd6d3B5MHc4Z3Q5eQ%3D%3D&utm_source=qr" target="_blank" rel="noopener" style="color: var(--muted); text-decoration: none;">
            @WW.BARBERSHOP
          </a><br />
          Maps: 
        </p>
        <div class="map-preview" style="margin-top: 10px;">
          <a href="https://maps.app.goo.gl/diKPhB8dXFuuF9Vz8?g_st=ic" target="_blank" rel="noopener">
            <img src="assets/lokasibarber.jpg" alt="Lokasi WW Barbershop di Google Maps" style="border-radius: var(--radius); width: 100%; border: 1px solid rgba(212,175,55,.18);">
            <span class="map-overlay">Buka di Google Maps</span>
          </a>
        </div>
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
