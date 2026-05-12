
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WW Barbershop | Gallery</title>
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
      <h1 class="page-title">Gallery</h1>
    </header>

    <section class="reveal">
      <div class="gallery-grid">

  <figure class="gallery-item" tabindex="0">
    <img src="assets/pompadour.jpg" alt="Pompadour" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Pompadour</h3>
      <p class="cut-desc">
        Volume tegas di atas dengan sisi rapi, cocok untuk tampilan classy dan elegan.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/undercut.jpg" alt="Undercut" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Undercut</h3>
      <p class="cut-desc">
        Kontras sisi tipis dan bagian atas lebih tebal, memberi kesan modern dan berani.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/taperfade.jpg" alt="Fade Cut" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Fade Cut</h3>
      <p class="cut-desc">
        Gradasi halus dari tipis ke tebal, terlihat clean dan profesional.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/buzzcut.jpg" alt="Buzz Cut" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Buzz Cut</h3>
      <p class="cut-desc">
        Potongan simpel dan maskulin, praktis tanpa perlu banyak styling.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/slickkbackk.jpg" alt="Slick Back" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Slick Back</h3>
      <p class="cut-desc">
        Rambut disisir ke belakang untuk tampilan rapi, dewasa, dan berkelas.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/texturefringe.jpg" alt="Textured" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Textured</h3>
      <p class="cut-desc">
        Potongan bertekstur natural, cocok untuk gaya santai tapi tetap stylish.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/modernmullet.jpg" alt="Mullet Modern" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Mullet Modern</h3>
      <p class="cut-desc">
        Gaya edgy, berani, dan penuh karakter untuk tampilan standout.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/twoooblock.jpg" alt="Two Block" loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Two Block</h3>
      <p class="cut-desc">
        Tren Korea yang fresh, clean, dan sangat stylish.
      </p>
    </figcaption>
  </figure>

  <figure class="gallery-item" tabindex="0">
    <img src="assets/hairlightsilver.jpg" alt="Highlight " loading="lazy" />
    <figcaption class="gallery-caption">
      <h3 class="cut-title">Highlight </h3>
      <p class="cut-desc">
        Warna silver grey yang clean dan modern, memberi kesan bold tanpa berlebihan.
      </p>
    </figcaption>
  </figure>

</div>

      </div>
    </section>

  </div>
</main>

<div class="modal" id="modal" aria-hidden="true">
  <div class="modal-card" role="dialog" aria-modal="true" aria-label="Preview gallery">
    <div class="modal-head">
      <p class="modal-title" id="modalTitle">Preview</p>
      <button class="modal-close" id="modalClose" type="button" aria-label="Tutup">✕</button>
    </div>
    <div class="modal-body">
      <img id="modalImg" src="" alt="" />
      <p class="modal-caption" id="modalCaption"></p>
    </div>
  </div>
</div>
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
