<?php
    include "./aset/fungsi.php";
    $dna=new dna;
    $link=$dna->koneksi();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" type="image/x-icon" href="aquadmin/images/favicon1.ico">

  <!-- primary meta tags -->
  <title>Herbaquatic</title>

  <!-- favicon -->
  <link rel="shortcut icon" href="favicon.svg" type="image/svg+xml">

  <!-- google font link -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="aset/css/animate.css">

  <!-- custom css link -->
  <link rel="stylesheet" href="./adex/assets/css/style.css?v=20">

  <!-- Swiper.js CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- preload images -->
  <link rel="preload" as="image" href="./adex/assets/images/hero-bg.png">
  <link rel="preload" as="image" href="./adex/assets/images/hero-slide-1.jpg">
  <link rel="preload" as="image" href="./adex/assets/images/hero-slide-2.jpg">
  <link rel="preload" as="image" href="./adex/assets/images/hero-slide-3.jpg">

<style>
  .section.project {
    padding: 40px 0;
  }

  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
  }

  .section-title {
    text-align: center;
    margin-bottom: 40px;
  }

  .grid-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
  }

  .project-card {
    background: #fff;
    width: calc(33.33% - 20px); /* 3 kolom dalam 1 baris */
    margin-bottom: 40px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }

  .card-banner {
    position: relative;
    overflow: hidden;
  }

  .card-banner img {
    width: 100%;
    height: auto;
    display: block;
  }

  .card-content {
    padding: 20px;
  }

  .card-content h3,
  .card-content p {
    margin: 0;
  }

  .card-meta-list {
    padding: 0;
    list-style: none;
  }

  .card-meta-item {
    display: inline-flex;
    align-items: center;
    margin-right: 10px;
    color: #888;
  }

  .card-meta-item ion-icon {
    margin-right: 5px;
  }
  
  .feature {
  padding: 70px 0;
  background-color: #ffffff;
  text-align: center;
  padding-left: 5%;   /* Padding 5% dari lebar elemen di sebelah kiri */
  padding-right: 5%;  /* Padding 5% dari lebar elemen di sebelah kanan */
}

.abt-container {
    max-width: 1200px;
  width: 90%;
  margin: 0 auto;
  padding: 20px 5%; 
}

.ab-container {
  display: flex;
  justify-content: center;
  align-items: center;
}

.about-content {
  max-width: 1000px;
  margin: 0 auto;
}

.about-heading-bold {
  font-size: 3.4rem !important;
  font-weight: 800 !important;
  color: #0f172a !important;
  margin-bottom: 24px !important;
  text-align: center !important;
  letter-spacing: -0.5px !important;
}

/* About Body Text Formatting - Enforce Large Readable Font Size */
.about-heading-bold {
  font-size: 3.4rem !important;
  font-weight: 800 !important;
  color: #0f172a !important;
  margin-bottom: 24px !important;
  text-align: center !important;
  letter-spacing: -0.5px !important;
}

/* Visi & Misi Modern Card Typography */
.card-title-modern {
  font-size: 2.2rem !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  margin-bottom: 10px !important;
}

.card-text-modern,
.card-text-modern p,
.card-text-modern span,
.card-text-modern div {
  font-size: 1.6rem !important;
  font-weight: 400 !important;
  color: #334155 !important;
  line-height: 1.7 !important;
  margin: 0 !important;
}

.card-text-modern p strong,
.card-text-modern p b {
  font-weight: 700 !important;
  color: #0f172a !important;
}

.about-body-text,
.about-body-text *,
.about-body-text > p,
.about-body-text > span,
.about-body-text > div {
  font-size: 19px !important;
  font-weight: 500 !important;
  line-height: 1.75 !important;
  color: #1e293b !important;
  max-width: 880px !important;
  margin: 0 auto 24px auto !important;
}

.about-body-text > p {
  text-align: justify !important;
}

.about-body-text > p strong,
.about-body-text > p b {
  font-weight: 700 !important;
  color: #0f172a !important;
}

/* Team & Researcher Grid Cards Hierarchy: Flexible Card Height & Responsive Name */
.feature div[class*="card"],
.feature div[class*="col"],
.feature div[class*="item"],
.about-content div[class*="card"],
.about-content div[class*="col"],
.about-content div[class*="item"],
[class*="accordion"] div[class*="card"],
[class*="accordion"] div[class*="col"],
[class*="accordion"] div[class*="item"],
.team-card,
.peneliti-card,
.grid-card {
  display: flex !important;
  flex-direction: column !important;
  justify-content: center !important;
  gap: 6px !important;
  min-height: 180px !important;
  padding: 16px 16px 20px 16px !important;
}

/* Nama Anggota */
.feature div[class*="col"] p:first-child,
.feature div[class*="col"] span:first-child,
.feature div[class*="card"] p:first-child,
.feature div[class*="card"] span:first-child,
.feature div[class*="item"] p:first-child,
.feature div[class*="item"] span:first-child,
.about-content div[class*="col"] p:first-child,
.about-content div[class*="col"] span:first-child,
.about-content div[class*="card"] p:first-child,
.about-content div[class*="card"] span:first-child,
[class*="accordion"] div[class*="col"] p:first-child,
[class*="accordion"] div[class*="col"] span:first-child,
[class*="accordion"] div[class*="card"] p:first-child,
[class*="accordion"] div[class*="card"] span:first-child,
[class*="accordion"] p:first-child,
[class*="accordion"] span:first-child,
.team-card .member-name,
.peneliti-card .member-name,
.grid-card .member-name {
  font-size: 15px !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  line-height: 1.35 !important;
  margin-bottom: 0 !important;
  display: block !important;
  word-break: break-word !important;
}

/* Peran / Institusi */
.feature div[class*="col"] p:nth-child(n+2),
.feature div[class*="col"] span:nth-child(n+2),
.feature div[class*="col"] h1,
.feature div[class*="col"] h2,
.feature div[class*="col"] h3,
.feature div[class*="card"] p:nth-child(n+2),
.feature div[class*="card"] span:nth-child(n+2),
.feature div[class*="card"] h1,
.feature div[class*="card"] h2,
.feature div[class*="card"] h3,
.feature div[class*="item"] p:nth-child(n+2),
.feature div[class*="item"] span:nth-child(n+2),
.about-content div[class*="col"] p:nth-child(n+2),
.about-content div[class*="col"] span:nth-child(n+2),
.about-content div[class*="col"] h1,
.about-content div[class*="col"] h2,
.about-content div[class*="col"] h3,
.about-content div[class*="card"] p:nth-child(n+2),
.about-content div[class*="card"] span:nth-child(n+2),
[class*="accordion"] div[class*="col"] p:nth-child(n+2),
[class*="accordion"] div[class*="col"] span:nth-child(n+2),
[class*="accordion"] div[class*="col"] h1,
[class*="accordion"] div[class*="col"] h2,
[class*="accordion"] div[class*="col"] h3,
[class*="accordion"] p:nth-child(n+2),
[class*="accordion"] span:nth-child(n+2),
.team-card .member-role,
.peneliti-card .member-role,
.grid-card .member-role {
  font-size: 13px !important;
  font-weight: 500 !important;
  color: #475569 !important;
  line-height: 1.5 !important;
  margin: 0 !important;
}

/* Tombol Accordion */
button[class*="accordion"],
.accordion-button,
.accordion-btn,
.about-body-text button,
.about-content button,
[class*="accordion"] button {
  width: fit-content !important;
  margin: 32px auto 32px auto !important;
  padding: 8px 24px !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 12px !important;
  background-color: #ecfdf5 !important;
  color: #065f46 !important;
  border: 1px solid rgba(16, 185, 129, 0.25) !important;
  border-radius: 20px !important;
  transition: all 0.3s ease !important;
  cursor: pointer !important;
}

button[class*="accordion"]:hover,
.accordion-button:hover,
.accordion-btn:hover,
.about-body-text button:hover,
.about-content button:hover,
[class*="accordion"] button:hover {
  background-color: #d1fae5 !important;
  border-color: #10b981 !important;
}

button[class*="accordion"] ion-icon,
button[class*="accordion"] i,
button[class*="accordion"] svg,
.accordion-button ion-icon,
.accordion-button i,
.accordion-button svg,
.accordion-btn ion-icon,
.accordion-btn i,
.accordion-btn svg,
.about-body-text button ion-icon,
.about-body-text button i,
.about-content button ion-icon,
.about-content button i,
[class*="accordion"] button ion-icon,
[class*="accordion"] button i {
  align-self: center !important;
  margin: 0 !important;
}

/* Teks Intro Anggota Herbaquatic */
.about-body-text em,
.about-body-text i,
.about-content p em,
.about-content p i,
.about-body-text [class*="panel"] > p:first-of-type {
  font-size: 15px !important;
  font-style: italic !important;
  color: #334155 !important;
}
@media only screen and (max-width: 1024px) {
  .feature {
    padding-left: 3%;   /* Mengurangi padding di layar tablet */
    padding-right: 3%;
  }
}

/* Media queries untuk smartphone dan layar yang sangat kecil */
@media only screen and (max-width: 768px) {
  .feature {
    padding-left: 2%;   /* Padding minimal di layar smartphone */
    padding-right: 2%;
  }
}

/* Media queries untuk layar sangat kecil seperti smartphone dalam mode potret */
@media only screen and (max-width: 480px) {
  .feature {
    padding-left: 1%;   /* Padding sangat minimal di layar kecil */
    padding-right: 1%;
  }
}

  @media (max-width: 768px) {
    .project-card {
      width: calc(50% - 20px); /* 2 kolom dalam 1 baris pada layar kecil */
    }
  }

  @media (max-width: 576px) {
    .project-card {
      width: 100%; /* 1 kolom penuh pada layar sangat kecil */
    }
  }

  /* Galeri Video Swiper & Lightbox Styles */
  .section-padding-galeri {
    padding: 70px 0;
    background: #091317;
    position: relative;
  }
  .video-swiper {
    padding: 20px 10px 60px 10px !important;
  }
  .video-card {
    background: #112229;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.08);
    transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .video-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(16, 185, 129, 0.25);
    border-color: rgba(52, 211, 153, 0.4);
  }
  .video-thumb-wrapper {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    overflow: hidden;
    background: #000;
  }
  .video-thumb-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  .video-card:hover .video-thumb-img {
    transform: scale(1.08);
  }
  .video-overlay {
    position: absolute;
    inset: 0;
    background: rgba(11, 26, 32, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
  }
  .video-card:hover .video-overlay {
    background: rgba(11, 26, 32, 0.55);
  }
  .play-btn-pulse {
    width: 58px;
    height: 58px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 2.4rem;
    box-shadow: 0 0 20px rgba(16, 185, 129, 0.6);
    transition: all 0.3s ease;
  }
  .video-card:hover .play-btn-pulse {
    transform: scale(1.15);
    box-shadow: 0 0 30px rgba(16, 185, 129, 0.9);
    background: linear-gradient(135deg, #34d399, #10b981);
  }
  .video-card-body {
    padding: 18px 20px;
    flex-grow: 1;
    display: flex;
    align-items: center;
    background: rgba(17, 34, 41, 0.95);
  }
  .video-card-title {
    color: #f1f5f9;
    font-size: 1.5rem;
    font-weight: 600;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 0;
  }
  .video-card:hover .video-card-title {
    color: #34d399;
  }

  /* Swiper Nav & Pagination Custom Styles */
  .video-swiper-next, .video-swiper-prev {
    color: #34d399 !important;
    background: rgba(11, 26, 32, 0.7);
    backdrop-filter: blur(8px);
    width: 44px !important;
    height: 44px !important;
    border-radius: 50%;
    border: 1px solid rgba(52, 211, 153, 0.3);
    transition: all 0.3s ease;
  }
  .video-swiper-next:after, .video-swiper-prev:after {
    font-size: 1.8rem !important;
    font-weight: bold;
  }
  .video-swiper-next:hover, .video-swiper-prev:hover {
    background: #10b981;
    color: #fff !important;
    box-shadow: 0 0 15px rgba(16, 185, 129, 0.5);
    transform: scale(1.1);
  }
  .video-swiper-pagination .swiper-pagination-bullet {
    background: #64748b;
    opacity: 0.6;
    width: 10px;
    height: 10px;
    transition: all 0.3s ease;
  }
  .video-swiper-pagination .swiper-pagination-bullet-active {
    background: #34d399;
    opacity: 1;
    width: 26px;
    border-radius: 6px;
    box-shadow: 0 0 10px rgba(52, 211, 153, 0.8);
  }

  /* Lightbox Modal Floating Popup */
  .video-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.35s ease;
  }
  .video-modal-overlay.active {
    opacity: 1;
    pointer-events: auto;
  }
  .video-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(5, 12, 16, 0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }
  .video-modal-wrapper {
    position: relative;
    z-index: 2;
    width: 90%;
    max-width: 960px;
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
    transform: scale(0.85);
    transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .video-modal-overlay.active .video-modal-wrapper {
    transform: scale(1);
  }
  .video-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    background: #1e293b;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  .video-modal-title {
    color: #f8fafc;
    font-size: 1.7rem;
    font-weight: 700;
    margin: 0;
  }
  .video-modal-close {
    background: rgba(255, 255, 255, 0.1);
    color: #cbd5e1;
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    cursor: pointer;
    transition: all 0.25s ease;
  }
  .video-modal-close:hover {
    background: #ef4444;
    color: #fff;
    transform: rotate(90deg);
  }
  .video-modal-body {
    padding: 0;
    background: #000;
  }
  .iframe-aspect-ratio {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 */
  }
  .iframe-aspect-ratio iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
  }
</style>

</head>
 
<body>

  <!-- #HEADER -->

  <header class="header" data-header>
    <div class="container">

      <a href="#hero" class="logo" style="display: flex; align-items: center; gap: 12px;">
        <img src="./adex/assets/images/indo.png" style="height: 36px; width: auto; object-fit: contain;" alt="Herbaquatic Indonesia" class="logo-light">
        <span class="logo-text">Herbaquatic Indonesia</span>
      </a>

      <nav class="navbar" data-navbar>

        <div class="navbar-top">
          <h1>Herbaquatic Indonesia</h1>

          <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
            <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
          </button>
        </div>

        <ul class="navbar-list">

          <li>
            <a href="#hero" class="navbar-link">Beranda</a>
          </li>

          <li>
            <a href="#profil" class="navbar-link">Visi Misi</a>
          </li>

          <li>
            <a href="#tanaman" class="navbar-link">Explore</a>
          </li>

          <li>
            <a href="#galeri" class="navbar-link">Galeri</a>
          </li>

          <li>
            <a href="#berita" class="navbar-link">Berita</a>
          </li>

          <li>
            <a href="#foot" class="navbar-link">Kontak</a>
          </li>

        </ul>

      </nav>

      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <ion-icon name="menu-outline" aria-hidden="true"></ion-icon>
      </button>
      <div class="overlay" data-nav-toggler data-overlay></div>
    </div>
  </header>

  <main>
    <article>

      <!-- #HERO (Immersive Full-width Slider with Glassmorphic Card Overlay) -->
      <section class="immersive-hero" id="hero" aria-label="home">
        <!-- Background Slider -->
        <div class="hero-slider" data-slider>
          <div class="slider-inner">
            <ul class="slider-container" data-slider-container>
              <li class="slider-item">
                <figure class="img-holder">
                  <img src="./adex/assets/images/hero-slide-1.jpg" alt="" class="img-cover">
                </figure>
              </li>
              <li class="slider-item">
                <figure class="img-holder">
                  <img src="./adex/assets/images/laut.jpg" alt="hero banner" class="img-cover">
                </figure>
              </li>
              <li class="slider-item">
                <figure class="img-holder">
                  <img src="./adex/assets/images/laut2.jpg" alt="" class="img-cover">
                </figure>
              </li>
            </ul>
          </div>
          <button class="slider-btn prev" aria-label="slide to previous" data-slider-prev>
            <ion-icon name="arrow-back"></ion-icon>
          </button>
          <button class="slider-btn next" aria-label="slide to next" data-slider-next>
            <ion-icon name="arrow-forward"></ion-icon>
          </button>
        </div>

        <!-- Dark Overlay for Readability -->
        <div class="hero-dim-overlay"></div>

        <!-- Floating Glassmorphic Content Card -->
        <div class="hero-overlay-container container">
          <div class="hero-card wow fadeInLeft" data-wow-delay="0.2s">
            <span class="hero-badge">Pusat Informasi Tumbuhan Air</span>
            <h1 class="h1 hero-title">Tropical<br><span class="text-green">Inland Water</span></h1>
            <p class="hero-text">
              Herbaquatic Indonesia mempromosikan studi dan konservasi spesies tumbuhan air serta menyediakan wadah informasi hasil riset ilmiah tumbuhan air.
            </p>
            <div class="hero-btn-group">
              <a href="#tanaman" class="btn btn-green">Jelajahi</a>
              <a href="#profil" class="btn btn-outline-white">Pelajari</a>
            </div>
          </div>
        </div>
      </section>

    <!-- Profil/About -->

      <section class="about" id="profil" aria-labelledby="about-label">
        <div class="container">
          <figure class="about-banner-modern">
            <img src="./adex/assets/images/hero-slide-1.jpg" loading="lazy" alt="about banner" class="about-img-rounded">
          </figure>
          <div class="about-cards-container">
            <?php
              $q = mysqli_query($link, "SELECT id_about, visi, misi, judul_about, isi_about, foto_about FROM about ORDER BY id_about DESC LIMIT 1"); 
              if ($d = mysqli_fetch_row($q)) {
            ?>
            <div class="about-card-modern wow fadeInUp" data-wow-delay="0.2s">
              <div class="card-icon-circle">
                <ion-icon name="eye-outline"></ion-icon>
              </div>
              <div>
                <h3 class="card-title-modern">Visi</h3>
                <div class="card-text-modern"><?php echo $d[1]; ?></div>
              </div>
            </div>
            
            <div class="about-card-modern wow fadeInUp" data-wow-delay="0.4s">
              <div class="card-icon-circle">
                <ion-icon name="rocket-outline"></ion-icon>
              </div>
              <div>
                <h3 class="card-title-modern">Misi & Tujuan</h3>
                <div class="card-text-modern"><?php echo $d[2]; ?></div>
              </div>
            </div>
            <?php } ?>
          </div>
        </div>
      </section>

      <!-- #PROFILE / TENTANG HERBAQUATIC -->

      <section class="feature" id="profil" aria-labelledby="feature-label">
        <div class="ab-container">
          <div class="about-content">
            <?php
              $q = mysqli_query($link, "SELECT id_about, visi, misi, judul_about, isi_about, foto_about FROM about ORDER BY id_about DESC LIMIT 1"); 
              if ($d = mysqli_fetch_row($q)) {
                $judul_about = !empty($d[3]) ? strip_tags($d[3]) : "Tentang Herbaquatic";
                $isi_about = $d[4];
            ?>
              <h2 class="about-heading-bold"><?php echo $judul_about; ?></h2>
              <div class="about-body-text"><?php echo $isi_about; ?></div>
            <?php } ?>
          </div>
        </div>
      </section>

    <!-- Akhir Profil-->
    
      <!--  #TANAMAN   -->

      <section class="section service" id="tanaman" aria-labelledby="service-label">
        <div class="container">
          <div class="section-header text-center" style="margin-bottom: 40px; text-align: center;">
            <h2 class="section-title-tanaman">Tumbuhan Akuatik</h2>
            <p class="section-subtitle-tanaman">Jelajahi berbagai keanekaragaman spesies tumbuhan air endemik dan komersial.</p>
          </div>
          <ul class="grid-list">
            <li>
              <div class="service-card iconic-card">
                <div class="iconic-card-bg">
                  <?php
                    $q=mysqli_query($link, "SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data ORDER BY id ASC limit 1");
                    while($d=mysqli_fetch_row($q)) {
                      echo "<img src='aquadmin/foto/$d[17]' class='iconic-img' alt='Kalimantan'>";
                    }
                  ?>
                </div>
                <div class="iconic-card-content">
                  <h3 class="h4 card-title">Tumbuhan Akuatik<br><span class="text-green">Kalimantan</span></h3>
                  <a href="plannt.php" class="btn btn-green iconic-btn">Lihat Detail</a>
                </div>
              </div>
            </li>


            <li>
              <div class="service-card iconic-card">
                <div class="iconic-card-bg">
                  <?php
                    $q=mysqli_query($link, "SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi ORDER BY id_sulawesi ASC limit 1");
                    while($d=mysqli_fetch_row($q)) {
                      echo "<img src='./adex/assets/images/56pp.jpg' class='iconic-img' alt='Sulawesi'>";
                    }
                  ?>
                </div>
                <div class="iconic-card-content">
                  <h3 class="h4 card-title">Tumbuhan Akuatik<br><span class="text-green">Sulawesi</span></h3>
                  <a href="taanaman.php" class="btn btn-green iconic-btn">Lihat Detail</a>
                </div>
              </div>
            </li>

            <li>
              <div class="service-card iconic-card">
                <div class="iconic-card-bg">
                  <?php
                    $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia ORDER BY id_dunia ASC limit 1"); 
                    while($d=mysqli_fetch_row($q)) {
                      echo "<img src='./adex/assets/images/acmella.jpg' class='iconic-img' alt='Komersial'>";
                    }
                  ?>
                </div>
                <div class="iconic-card-content">
                  <h3 class="h4 card-title">Tumbuhan Akuatik<br><span class="text-green">Komersial</span></h3>
                  <a href="tanamaan.php" class="btn btn-green iconic-btn">Lihat Detail</a>
                </div>
              </div>
            </li>
          </ul>

        </div>
      </section>

    <!-- Galeri Video -->
    <section id="galeri" class="section-padding-galeri">
      <div class="container">
        <div class="section-header text-center" style="margin-bottom: 30px;">
          <h2 class="h2 section-title wow fadeInDown" data-wow-delay="0.3s" style="text-align: center; color: #ffffff;">Galeri Video</h2>
          <p style="color: #94a3b8; font-size: 1.6rem; margin-top: 8px;">Kumpulan video seputar tumbuhan akuatik dan riset Herbaquatic</p>
        </div>
        
        <!-- Swiper Galeri Carousel -->
        <div class="swiper video-swiper wow fadeInUp" data-wow-delay="0.3s">
          <div class="swiper-wrapper">
            <?php
              // Cek apakah kolom tipe & thumb sudah ada — tambah jika belum
              $col_check = mysqli_query($link, "SHOW COLUMNS FROM galeri LIKE 'tipe'");
              if (mysqli_num_rows($col_check) === 0) {
                mysqli_query($link, "ALTER TABLE galeri ADD COLUMN tipe VARCHAR(20) DEFAULT 'youtube'");
                mysqli_query($link, "ALTER TABLE galeri ADD COLUMN thumb TEXT");
                mysqli_query($link, "UPDATE galeri SET tipe='youtube' WHERE tipe IS NULL OR tipe=''");
              }

              $q = mysqli_query($link, "SELECT id_galeri, judul, video, tipe, thumb FROM galeri ORDER BY id_galeri DESC");
              while($d = mysqli_fetch_assoc($q)) {
                $judul     = !empty($d['judul']) ? htmlspecialchars($d['judul']) : "Video Herbaquatic";
                $raw_video = $d['video'];
                $tipe      = !empty($d['tipe'])  ? $d['tipe']  : 'youtube';
                $thumb_db  = !empty($d['thumb']) ? $d['thumb'] : '';

                if ($tipe === 'mp4') {
                    // Video lokal MP4
                    $embed_url = htmlspecialchars($raw_video);
                    if (!empty($thumb_db)) {
                        $thumb_url = htmlspecialchars($thumb_db);
                    } else {
                        $thumb_url = ''; // akan pakai poster dari video
                    }
                    $data_tipe = 'mp4';
                } else {
                    // YouTube
                    $yt_id = '';
                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $raw_video, $matches)) {
                        $yt_id = $matches[1];
                    }
                    if (!empty($yt_id)) {
                        $thumb_url = "https://img.youtube.com/vi/{$yt_id}/hqdefault.jpg";
                        $embed_url = "https://www.youtube.com/embed/{$yt_id}?autoplay=1&rel=0";
                    } else {
                        $thumb_url = "./adex/assets/images/hero-slide-1.jpg";
                        $embed_url = htmlspecialchars($raw_video);
                    }
                    $data_tipe = 'youtube';
                }
            ?>
            <div class="swiper-slide">
              <div class="video-card"
                   data-video-src="<?php echo $embed_url; ?>"
                   data-video-title="<?php echo $judul; ?>"
                   data-video-tipe="<?php echo $data_tipe; ?>">
                <div class="video-thumb-wrapper">
                  <?php if (!empty($thumb_url)): ?>
                    <img src="<?php echo $thumb_url; ?>" alt="<?php echo $judul; ?>" loading="lazy" class="video-thumb-img">
                  <?php else: ?>
                    <video src="<?php echo $embed_url; ?>" class="video-thumb-img" muted preload="metadata" style="pointer-events:none;"></video>
                  <?php endif; ?>
                  <div class="video-overlay">
                    <div class="play-btn-pulse">
                      <ion-icon name="play-sharp"></ion-icon>
                    </div>
                  </div>
                </div>
                <div class="video-card-body">
                  <h3 class="video-card-title"><?php echo $judul; ?></h3>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
          <!-- Navigation & Pagination -->
          <div class="swiper-button-next video-swiper-next"></div>
          <div class="swiper-button-prev video-swiper-prev"></div>
          <div class="swiper-pagination video-swiper-pagination"></div>
        </div>
      </div>
    </section>
    <!-- Akhir Galeri -->  

      
    <!-- #BERITA -->
    <section class="section project" id="berita" aria-labelledby="project-label">
      <div class="container">
        <h2 class="h2 section-title" id="project-label">
          BERITA TERKINI
        </h2>
        <div class="news-grid">
          <?php
            $q=mysqli_query($link, "SELECT id_artikel, judul, tanggal, isi, foto FROM artikel ORDER BY id_artikel DESC LIMIT 3"); 
            $blog_pages = ['blog.php', 'blog2.php', 'blog3.php'];
            $idx = 0;
            while($d=mysqli_fetch_row($q)) {
              $target_url = isset($blog_pages[$idx]) ? $blog_pages[$idx] : 'blog.php';
              $idx++;
              
              // Clean HTML tags and entities from title
              $judul_clean = strip_tags($d[1]);
              $judul_clean = html_entity_decode($judul_clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');
              $judul = trim(str_replace('&nbsp;', ' ', $judul_clean));
              if (empty($judul)) { $judul = "Berita Herbaquatic"; }

              $tanggal_raw = !empty($d[2]) ? $d[2] : "";
              $tanggal = (!empty($tanggal_raw) && $tanggal_raw != '0000-00-00') ? date("d M Y", strtotime($tanggal_raw)) : "Berita";

              // Clean HTML tags and entities from content
              $isi_clean = strip_tags($d[3]);
              $isi_clean = html_entity_decode($isi_clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');
              $isi = trim(str_replace('&nbsp;', ' ', $isi_clean));
              
              $foto = !empty($d[4]) ? "aquadmin/foto/" . $d[4] : "./adex/assets/images/hero-slide-1.jpg";
          ?>
          <div class="news-card wow fadeInUp" data-wow-delay="<?php echo ($idx * 0.2); ?>s">
            <div class="news-banner">
              <a href="<?php echo $target_url; ?>" data-toggle="tab" data-id="<?php echo $d[0]; ?>">
                <img src="<?php echo $foto; ?>" alt="<?php echo $judul; ?>" loading="lazy" class="news-img">
              </a>
              <span class="news-badge">
                <ion-icon name="calendar-outline"></ion-icon>
                <?php echo $tanggal; ?>
              </span>
            </div>
            <div class="news-content">
              <h3 class="news-title">
                <a href="<?php echo $target_url; ?>" data-toggle="tab" data-id="<?php echo $d[0]; ?>">
                  <?php echo $judul; ?>
                </a>
              </h3>
              <p class="news-excerpt">
                <?php echo $isi; ?>
              </p>
              <a href="<?php echo $target_url; ?>" class="news-read-more" data-toggle="tab" data-id="<?php echo $d[0]; ?>">
                Baca Selengkapnya
                <ion-icon name="arrow-forward-outline"></ion-icon>
              </a>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </section>

      
  </main>


  <!-- #FOOTER -->  
<footer class="footer" id="foot">
  <div class="container-footer">
    <div class="copyright-column">
      <p style="font-size: 16px">&copy;2024 | All Rights Reserved</p>
    </div>
    <div class="sosmed-column">
      <ul class="social-icon">
        <li class="social-icon__item"><a class="social-icon__link" href="https://www.facebook.com/brbihdepok/">
            <ion-icon name="logo-facebook"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="https://twitter.com/balitbangdias">
            <ion-icon name="logo-twitter"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="https://www.youtube.com/channel/UCBuN3prl0xAX8tWp6XtF4OA">
            <ion-icon name="logo-youtube"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="https://www.instagram.com/brbih_depok/">
            <ion-icon name="logo-instagram"></ion-icon>
          </a></li>
      </ul>
    </div>
  </div>
</footer>


    <!-- Go to Top Link -->
    <a href="#" class="back-to-top">
    	<i class="lni-arrow-up"></i>
    </a>
    
    <!-- Preloader -->
    <div id="preloader">
      <div class="loader" id="loader-1"></div>
    </div>
    <!-- End Preloader -->
  </footer>

  <!-- Floating Lightbox Modal Popup for Videos -->
  <div id="video-lightbox-modal" class="video-modal-overlay" aria-hidden="true">
    <div class="video-modal-backdrop"></div>
    <div class="video-modal-wrapper">
      <div class="video-modal-header">
        <h4 id="video-modal-title" class="video-modal-title"></h4>
        <button id="video-modal-close" class="video-modal-close" aria-label="Close modal">
          <ion-icon name="close-outline"></ion-icon>
        </button>
      </div>
      <div class="video-modal-body">
        <!-- YouTube embed -->
        <div class="iframe-aspect-ratio" id="modal-youtube-wrap">
          <iframe id="video-modal-iframe" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <!-- HTML5 MP4 player -->
        <div class="iframe-aspect-ratio" id="modal-mp4-wrap" style="display:none;">
          <video id="video-modal-player" controls controlsList="nodownload" style="width:100%;height:100%;background:#000;">
            <source id="video-modal-source" src="" type="video/mp4">
            Browser Anda tidak mendukung pemutaran video HTML5.
          </video>
        </div>
      </div>
    </div>
  </div>

  <!-- custom js link  -->
  <script src="./adex/assets/js/script.js?v=4"></script>

  <!-- Swiper.js Script -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- ionicon -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <!-- Galeri Video Swiper & Lightbox Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Initialize Swiper
      if (typeof Swiper !== 'undefined') {
        new Swiper('.video-swiper', {
          slidesPerView: 1,
          spaceBetween: 20,
          loop: true,
          autoplay: {
            delay: 4000,
            disableOnInteraction: false,
          },
          pagination: {
            el: '.video-swiper-pagination',
            clickable: true,
          },
          navigation: {
            nextEl: '.video-swiper-next',
            prevEl: '.video-swiper-prev',
          },
          breakpoints: {
            576: {
              slidesPerView: 2,
              spaceBetween: 20,
            },
            992: {
              slidesPerView: 3,
              spaceBetween: 24,
            },
            1200: {
              slidesPerView: 4,
              spaceBetween: 28,
            }
          }
        });
      }

      // Lightbox Modal Logic — mendukung YouTube & MP4 lokal
      const modal         = document.getElementById('video-lightbox-modal');
      const iframe        = document.getElementById('video-modal-iframe');
      const mp4Player     = document.getElementById('video-modal-player');
      const mp4Source     = document.getElementById('video-modal-source');
      const ytWrap        = document.getElementById('modal-youtube-wrap');
      const mp4Wrap       = document.getElementById('modal-mp4-wrap');
      const modalTitle    = document.getElementById('video-modal-title');
      const closeBtn      = document.getElementById('video-modal-close');
      const backdrop      = document.querySelector('.video-modal-backdrop');

      document.querySelectorAll('.video-card').forEach(card => {
        card.addEventListener('click', function () {
          const src   = this.getAttribute('data-video-src');
          const title = this.getAttribute('data-video-title');
          const tipe  = this.getAttribute('data-video-tipe') || 'youtube';

          if (!src) return;

          if (modalTitle) modalTitle.textContent = title || 'Video Player';

          if (tipe === 'mp4') {
            // Tampilkan HTML5 player, sembunyikan iframe
            ytWrap.style.display  = 'none';
            mp4Wrap.style.display = 'block';
            iframe.src = '';
            mp4Source.src = src;
            mp4Player.load();
            mp4Player.play().catch(() => {});
          } else {
            // Tampilkan iframe YouTube, sembunyikan HTML5 player
            mp4Wrap.style.display  = 'none';
            ytWrap.style.display   = 'block';
            mp4Player.pause();
            iframe.src = src;
          }

          modal.classList.add('active');
          document.body.style.overflow = 'hidden';
        });
      });

      function closeModal() {
        if (modal) {
          modal.classList.remove('active');
          iframe.src = '';
          mp4Player.pause();
          mp4Source.src = '';
          mp4Player.load();
          document.body.style.overflow = '';
        }
      }

      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (backdrop)  backdrop.addEventListener('click', closeModal);

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
          closeModal();
        }
      });
    });
  </script>

</body>

</html>