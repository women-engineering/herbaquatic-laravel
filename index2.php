<?php
    include "aset/fungsi.php";
    $dna=new dna;
    $link=$dna->koneksi();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Herbaquatic</title>
    
    <!--- favicon-->
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

    <!--- google font link-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700&display=swap" rel="stylesheet">

    <!-- custom css link -->
    <link rel="stylesheet" href="./assets/css/style.css">

    <!-- Swiper.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- 
    - preload images
    -->
    <link rel="preload" as="image" href="./assets/images/hero-bg.jpg">
    <link rel="preload" as="image" href="./assets/images/hero-slide-1.jpg">
    <link rel="preload" as="image" href="./assets/images/hero-slide-2.jpg">
    <link rel="preload" as="image" href="./assets/images/hero-slide-3.jpg">


  </head>
  <style>
    .center {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 60px;
    }
    #ini{
      padding:30px;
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
  <body>
    <!-- Header  -->
    <header id="header-wrap">
    <header class="header1" data-header>
    <div class="container1">

      <a href="#" class="logo">
        <img src="./assets/images/logo-light.svg" width="74" height="24" alt="Adex home" class="logo-light">

        <img src="./assets/images/logo-dark.svg" width="74" height="24" alt="Adex home" class="logo-dark">
      </a>

      <nav class="navbar" data-navbar>

        <div class="navbar-top">
          <a href="#" class="logo">
            <img src="./assets/images/logo-light.svg" width="74" height="24" alt="Adex home">
          </a>

          <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
            <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
          </button>
        </div>

        <ul class="navbar-list">

          <li>
            <a href="#" class="navbar-link">Beranda</a>
          </li>

          <li>
            <a href="#" class="navbar-link">Profil</a>
          </li>

          <li>
            <a href="#" class="navbar-link">Tanaman</a>
          </li>

          <li>
            <a href="#" class="navbar-link">Galeri</a>
          </li>

          <li>
            <a href="#" class="navbar-link">Berita</a>
          </li>

          <li>
            <a href="#" class="navbar-link">Contact</a>
          </li>

        </ul>



        <ul class="social-list">

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-twitter"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-facebook"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-dribbble"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-youtube"></ion-icon>
            </a>
          </li>

        </ul>

      </nav>

      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <ion-icon name="menu-outline" aria-hidden="true"></ion-icon>
      </button>

      <div class="overlay" data-nav-toggler data-overlay></div>

    </div>
    </header>
    <!-- Akhir Header -->

    <!-- Profil -->

    <div id="feature">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6 col-md-12 col-sm-12 padding  feature-bg">
            <div class="text-wrapper">
              <div>
                  <br><br>
                <h2 class="wow fadeInLeft text-left" data-wow-delay="0.3s">
                  <?php
                      $q=mysqli_query($link,"SELECT id_about,visi,misi,judul_about,isi_about, foto_about FROM about ORDER BY id_about DESC limit 1"); 
                      while($d=mysqli_fetch_row($q)) {
                        echo"$d[3]";?>
                </h2>
                <div class="wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="300ms">
                <?php
                  echo "$d[4]";
                }
                ?>
                </div>
                <br>
              </div>
            </div>
          </div>
          <div class="col-lg-6 col-md-12 col-sm-12 padding-none feature-bg">
            <div class="feature-thumb">
              <div class="feature-item wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="0.3s">
                <div class="feature">
                <?php
                  $q=mysqli_query($link,"SELECT id_about,visi,misi,judul_about,isi_about, foto_about FROM about ORDER BY id_about DESC limit 1"); 
                  while($d=mysqli_fetch_row($q)) {
                    echo "<img src='aquadmin/foto/$d[5]' class=img-responsive width=300px;>";
                    ?>
                    <br><br>
                    <h3>VISI DAN MISI</h3>
                        <?php
                            echo"$d[1]";
                        ?>
                        <br><br>
                    <h3>TUJUAN</h3>
                        <?php
                         echo"$d[2]";?>
                        <br>
                        <?php
                      }?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Akhir Profil-->

    <!-- Tanaman -->
    <section id="team" class="section-padding text-center">
      <div class="container">
        <div class="section-header text-center">
          <h2 class="section-title wow fadeInDown" data-wow-delay="0.3s">Tanaman Akuatik</h2><br>
        </div>
        <div class="row">
          <div class="column" style="background-color:#fff;">
            <h3 class="wow fadeInUp text-left" data-wow-delay="0.3s">Tanaman Akuatik Indonesia</h3>
            <div class="row">
              <div class="col-md-12 wow fadeInUp text-left">
                <h5><strong><a href="plannt.php">Tanaman Akuatik Kalimantan (Buchepalandra)</a></strong></h5>
                <?php
                  $q=mysqli_query($link, "SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data ORDER BY id ASC limit 1");
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="wow fadeInUp" data-wow-delay="0.3s">
                    <div class="text-left">
                      <a class="am" href="plannt.php" data-toggle="tab">Buchepalandra, sp.</a>
                    </div>
                    <a class="am text-left" data-toggle="tab" dt-id="<?php echo $d[0] ?>"><?php 
                      echo "<img src='aquadmin/foto/$d[17]'width=200; height=200;>";
                    ?></a>
                  </div>
                  <?php 
                  }
                ?>
                <br><br>
              </div>
              
              <div class="col-md-12 wow fadeInUp text-left">
                <h5><strong>Tanaman Akuatik Sulawesi</strong></h5>
                <?php
                  $q=mysqli_query($link, "SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi ORDER BY id_sulawesi ASC limit 1");
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="wow fadeInUp" data-wow-delay="0.3s">
                      <br>
                    <a class="am text-left" data-toggle="tab" dataa-id="<?php echo $d[0] ?>"><?php 
                      echo "<img src='aquadmin/foto/$d[4]'width=200; height=200;>";
                    ?></a>
                  </div>
                  <?php 
                  }
                ?>
              </div>
            </div>
            <br>
          </div>
          <div class="column" style="background-color:#fff;">
            <h3 class="wow fadeInDown text-left" data-wow-delay="0.3s">Tanaman Akuatik Dunia</h3>
            <div class="row">
              <div class="col-md-12 text-left">
                <h5 class="wow fadeInDown text-left"><strong>Tanaman Akuatik Komersial</strong></h5> <!--<a href="tanamaan.php"> </a> /untuk menampilkan tanaman dunia-->
                <?php
                  $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia ORDER BY id_dunia ASC limit 1"); 
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="wow fadeInDown text-left" data-wow-delay="0.3s">
                    <div class="text-left" id="plant">
                      <a class="am" href="" data-toggle="tab" data-id="<?php echo $d[0]?>"></a> <!--<?php echo "$d[1]";?> /untuk menampilkan nama tanaman dunia-->
                    </div>
                    <a class="am text-left" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php 
                      echo "<img src='aquadmin/foto/$d[7]'width=200; height=200;>";
                    ?></a>
                  </div>
                  <?php 
                  }
                ?>
              </div>
            </div>
            <br>
            
          </div>
        </div>
      </div>
    </section>
    <!--  Akhir Tanaman -->
    
    <!-- Galeri Video -->
    <section id="portfolios" class="section-padding-galeri">
      <div class="container">
        <div class="section-header text-center" style="margin-bottom: 30px;">
          <h2 class="section-title wow fadeInDown" data-wow-delay="0.3s" style="color: #ffffff;">Galeri Video</h2>
          <p style="color: #94a3b8; font-size: 1.6rem; margin-top: 8px;">Kumpulan video seputar tumbuhan akuatik dan riset Herbaquatic</p>
        </div>
        
        <!-- Swiper Galeri Carousel -->
        <div class="swiper video-swiper wow fadeInUp" data-wow-delay="0.3s">
          <div class="swiper-wrapper">
            <?php
              $q=mysqli_query($link, "SELECT id_galeri,judul,video FROM galeri");
              while($d=mysqli_fetch_row($q)) {
                $judul = !empty($d[1]) ? htmlspecialchars($d[1]) : "Video Herbaquatic";
                $raw_video = $d[2];
                
                // Helper YouTube parser
                $yt_id = '';
                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $raw_video, $matches)) {
                    $yt_id = $matches[1];
                }
                
                if (!empty($yt_id)) {
                    $thumb_url = "https://img.youtube.com/vi/{$yt_id}/hqdefault.jpg";
                    $embed_url = "https://www.youtube.com/embed/{$yt_id}?autoplay=1&rel=0";
                } else {
                    $thumb_url = "./assets/images/hero-slide-1.jpg";
                    $embed_url = $raw_video;
                }
            ?>
            <div class="swiper-slide">
              <div class="video-card" data-video-src="<?php echo $embed_url; ?>" data-video-title="<?php echo $judul; ?>">
                <div class="video-thumb-wrapper">
                  <img src="<?php echo $thumb_url; ?>" alt="<?php echo $judul; ?>" loading="lazy" class="video-thumb-img">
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
  
    <!-- Berita -->
    <section id="blog" class="section-padding">
      <div class="container">
        <div class="section-header text-center">
          <h2 class="section-title wow fadeInDown" data-wow-delay="0.3s">Berita Terkini</h2>
        </div>
        <!-- Isi Blog -->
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

              $foto = !empty($d[4]) ? "aquadmin/foto/" . $d[4] : "./assets/images/hero-slide-1.jpg";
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
        <!-- Isi Blog Ends -->
      </div>
    </section>
    <!-- Akhir Berita -->

    <!-- Media Sosial -->
    <div id="clients" class="section-padding bg-gray">
      <div class="container">
        <div class="section-header text-center">
          <h2 class="section-title wow fadeInDown" data-wow-delay="0.3s">MEDIA SOSIAL</h2>
          <p></p>
        </div>
        <div class="row">
        <div class="col-lg-1 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="0.3s"></div>
          <div class="col-lg-2 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="0.3s">
            <div class="client-item-wrapper">
              <a href="https://www.facebook.com/brbihdepok/" ><img class="img-fluid" src="images/facebook.png" width="100px" alt=""></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="0.6s">
            <div class="client-item-wrapper">
              <a  href="https://twitter.com/balitbangdias"><img class="img-fluid" src="images/twitter.png" width="110px" alt=""></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="0.9s">
            <div class="client-item-wrapper">
              <a href="https://www.instagram.com/brbih_depok/" ><img class="img-fluid" src="images/instagram.png" width="100px"alt=""></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="1.2s">
            <div class="client-item-wrapper"><br>
              <a href="https://www.youtube.com/channel/UCBuN3prl0xAX8tWp6XtF4OA"> <img class="img-fluid"  href="" src="images/y.png" width="500px" alt=""></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="1.2s">
            <div class="client-item-wrapper">
              <a href="https://brbihdepok.brsdm.kkp.go.id/"> <img class="img-fluid"  href="" src="images/web.png" width="110px" alt=""></a>
            </div>
          </div>
          <div class="col-lg-1 col-md-3 col-xs-12 wow fadeInUp" data-wow-delay="0.3s"></div>
        </div>
      </div>
    </div>
    <!-- Akhir Media Sosial -->

    <!-- Kontak -->
    <section id="contact" class="section-padding">    
      <div class="container">
        <div class="row contact-form-area wow fadeInUp" data-wow-delay="0.4s">          
          <div class="col-md-6">
              <div id="map-canvas">
                  <iframe width='100%' height='400' frameborder='0' scrolling='no' marginheight='0' marginwidth='0' src='https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.945303228027!2d106.81133201523694!3d-6.401049464387493!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e95e20e651b1%3A0x42cd11a4c23fa593!2sJl.+Perikanan+Raya+No.5%2C+Pancoran+MAS%2C+Kota+Depok%2C+Jawa+Barat+16436!5e0!3m2!1sid!2sid!4v1492393932672'></iframe> 
              </div>
          </div>
          <div class="col-md-6 col-lg-6 col-sm-12">
            <div class="contact-right-area wow fadeIn">
              <div class="contact-title">
                <h1>Balai Penelitian dan Pengembangan Budidaya Ikan Hias | Balitbangdias</h1>
                </div>
              <h2>Contact Us</h2>
              <div class="contact-right">
                <div class="single-contact">
                  <div class="contact-icon">
                    <i class="lni-map-marker"></i>
                  </div>
                  <p>Jl. Perikanan, No. 13, Pancoran Mas, Kota Depok, Jawa Barat 16436.</p>
                </div>
                <div class="single-contact">
                  <div class="contact-icon">
                    <i class="lni-alarm-clock"></i>
                  </div>
                  <p>Senin - Jum'at<br>07.00 - 15.00 WIB</p>
                </div>
                <div class="single-contact">
                  <div class="contact-icon">
                    <i class="lni-envelope"></i>
                  </div>
                  <p>publikasi.bppbih@gmail.com</p>
                </div>
                <div class="single-contact">
                  <div class="contact-icon">
                    <i class="lni-phone-handset"></i>
                  </div>
                  <p>(021) 7520482, 77206803, 7721697</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> 
    </section>
    <!-- Akhir Kontak -->
    
    <!-- Copyright -->
    <div class="copyright">
      <div class="container">
        <div class="row">
          <!-- Visitor Counter -->            
          <div class="col-lg-4 col-md-3 col-xs-12">
            <a title="web hit counter"><img src="https://counter4.wheredoyoucomefrom.ovh/private/freecounterstat.php?c=gw9efbrfg3tl7drmzd15jtw6c1cp6jna" border="0" title="web hit counter" alt="web hit counter"></a>
          </div>
          <!-- Akhir Visitor Counter -->
          <div class="col-lg-4 col-md-4 col-xs-12">     
            <div class="social-icon text-center">
              <p class="float-right">© 2019 BRBIH Depok. All Rights Reserved</a></p>
            </div>
          </div>
          <div class="col-lg-4 col-md-5 col-xs-12">
          </div> 
        </div>
      </div>
    </div>
    <!-- Akhir Copyright -->

    <!-- Go to Top Link -->
    <a href="#" class="back-to-top">
    	<i class="lni-arrow-up"></i>
    </a>
    
    <!-- Preloader -->
    <div id="preloader">
      <div class="loader" id="loader-1"></div>
    </div>
    <!-- End Preloader -->
    
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="aset/js/jquery-min.js"></script>
    <script src="aset/js/popper.min.js"></script>
    <script src="aset/js/bootstrap.min.js"></script>
    <script src="aset/js/owl.carousel.min.js"></script>
    <script src="aset/js/jquery.mixitup.js"></script>
    <script src="aset/js/wow.js"></script>
    <script src="aset/js/jquery.nav.js"></script>
    <script src="aset/js/scrolling-nav.js"></script>
    <script src="aset/js/jquery.easing.min.js"></script>
    <script src="aset/js/jquery.counterup.min.js"></script>  
    <script src="aset/js/nivo-lightbox.js"></script>     
    <script src="aset/js/jquery.magnific-popup.min.js"></script>     
    <script src="aset/js/waypoints.min.js"></script>   
    <script src="aset/js/jquery.slicknav.js"></script>
    <script src="aset/js/main.js"></script>
    <script src="aset/js/form-validator.min.js"></script>
    <script src="aset/js/contact-form-script.min.js"></script>
    <script src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.945303228027!2d106.81133201523694!3d-6.401049464387493!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e95e20e651b1%3A0x42cd11a4c23fa593!2sJl.+Perikanan+Raya+No.5%2C+Pancoran+MAS%2C+Kota+Depok%2C+Jawa+Barat+16436!5e0!3m2!1sid!2sid!4v1492393932672"></script>
    <script src="js/script.js"></script>
    <script language="javascript">
        $(document).ready(function(e){
            $("#judul a").click(function(e){
                pk=$(this).attr('data-id');
                console.log("klik artikel dengan pk: "+pk);
                window.location.href ="blog.php?p=artikel&pk="+pk;
                $.ajax({
                    url:"aset/proses.php",
                    type:"POST",
                    data:"p=artikel&pk="+pk,
                    dataType:"json"
                })
                .done(function(d){
                   console.log("cek: "+d.judul);
                  })
                .fail(function(msg){
                    console.log(msg);
                })
                });
        });
    </script>
    <!--menampilkan data tanaman kalimantan sesuai dengan data pk-->
    <script language="javascript">
        $(document).ready(function(e){
            $("#leaf a").click(function(e){
                pk=$(this).attr('dt-id');
                console.log("klik tanaman dengan pk: "+pk);
                window.location.href ="leaf.php?p=leaf&pk="+pk;
            });
        });
    </script>
    <!--/#menampilkan data tanaman kalimantan sesuai dengan data pk-->  
    
    <!--menampilkan data tanaman sulawesi sesuai dengan data pk-->
    <script language="javascript">
        $(document).ready(function(e){
            $("#tnm a").click(function(e){
                pk=$(this).attr('dataa-id');
                console.log("klik tanaman dengan pk: "+pk);
                window.location.href ="leaf.php?p=tnm&pk="+pk;
            });
        });
    </script>
    <!--/#menampilkan data tanaman sulawesi sesuai dengan data pk-->
    
    <!--menampilkan data tanaman dunia sesuai dengan data pk-->
    <script language="javascript">
        $(document).ready(function(e){
            $("#plant a").click(function(e){
                pk=$(this).attr('data-id');
                console.log("klik tanaman dengan pk: "+pk);
                window.location.href ="leaf.php?p=plant&pk="+pk;
            });
        });
    </script>
    <!--/#menampilkan data tanaman dunia sesuai dengan data pk-->  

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
          <div class="iframe-aspect-ratio">
            <iframe id="video-modal-iframe" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>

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

        // Lightbox Modal Logic
        const modal = document.getElementById('video-lightbox-modal');
        const iframe = document.getElementById('video-modal-iframe');
        const modalTitle = document.getElementById('video-modal-title');
        const closeBtn = document.getElementById('video-modal-close');
        const backdrop = document.querySelector('.video-modal-backdrop');

        const videoCards = document.querySelectorAll('.video-card');

        videoCards.forEach(card => {
          card.addEventListener('click', function () {
            const src = this.getAttribute('data-video-src');
            const title = this.getAttribute('data-video-title');
            
            if (src) {
              iframe.src = src;
              if (modalTitle) modalTitle.textContent = title || 'Video Player';
              modal.classList.add('active');
              document.body.style.overflow = 'hidden';
            }
          });
        });

        function closeModal() {
          if (modal) {
            modal.classList.remove('active');
            iframe.src = '';
            document.body.style.overflow = '';
          }
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (backdrop) backdrop.addEventListener('click', closeModal);

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
          }
        });
      });
    </script>
  </body>
</html>
    