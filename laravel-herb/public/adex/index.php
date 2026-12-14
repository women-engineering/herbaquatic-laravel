<?php
    include "../aset/fungsi.php";
    $dna=new dna;
    $link=$dna->koneksi();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- primary meta tags -->
  <title>Herbaquatic</title>

  <!-- favicon -->
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <!-- google font link -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700&display=swap" rel="stylesheet">

  <!-- custom css link -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- preload images -->
  <link rel="preload" as="image" href="./assets/images/hero-bg.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-slide-1.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-slide-2.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-slide-3.jpg">

</head>

<body>

  <!-- #HEADER -->

  <header class="header" data-header>
    <div class="container">

      <a href="#" class="logo">
        <img src="./assets/images/indo.png" width="100" height="24" alt="Adex home" class="logo-light">

        <img src="./assets/images/indo.png" width="74" height="24" alt="Adex home" class="logo-dark">
      </a>

      <nav class="navbar" data-navbar>

        <div class="navbar-top">
          <h1>Herbaquatic</h1>

          <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
            <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
          </button>
        </div>

        <ul class="navbar-list">

          <li>
            <a href="#hero" class="navbar-link">Beranda</a>
          </li>

          <li>
            <a href="#about" class="navbar-link">Profil</a>
          </li>

          <li>
            <a href="#tanaman" class="navbar-link">Tanaman</a>
          </li>

          <li>
            <a href="#galeri" class="navbar-link">Galeri</a>
          </li>

          <li>
            <a href="#berita" class="navbar-link">Berita</a>
          </li>

          <li>
            <a href="#foot" class="navbar-link">Contact</a>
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

      <!-- #HERO -->
      <section class="section hero has-bg-image" id="hero" aria-label="br"
        style="background-image: url('./assets/images/hero-bg.png')">
        <div class="container">
          <div class="hero-content">
            <h1 class="h1 hero-title">Tropical Inland Water</h1>
            <p class="hero-text">
              Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia  dan untuk menyediakan forum untuk pertukaran informasi.
            </p>
          </div>
          <div class="hero-slider" data-slider>
            <div class="slider-inner">
              <ul class="slider-container" data-slider-container>
                <li class="slider-item">
                  <figure class="img-holder" style="--width: 575; --height: 550;">
                    <img src="./assets/images/hero-slide-1.jpg" width="575" height="550" alt="" class="img-cover">
                  </figure>
                </li>
                <li class="slider-item">
                  <div class="hero-card">
                    <figure class="img-holder" style="--width: 575; --height: 550;">
                      <img src="./assets/images/laut.jpg" width="575" height="550" alt="hero banner"
                        class="img-cover">
                    </figure>
                </li>
                <li class="slider-item">
                  <figure class="img-holder" style="--width: 575; --height: 550;">
                    <img src="./assets/images/laut2.jpg" width="575" height="550" alt="" class="img-cover">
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
        </div>
      </section>

    <!-- Profil/About -->

      <section class="about" id="about" aria-labelledby="about-label">
        <div class="container">
          <figure class="about-banner">
            <img src="./assets/images/about-banner2.png" width="800" height="580" loading="lazy" alt="about banner"
              class="w-100">
          </figure>
          <div class="about-container">
            <ul>
            <li class="about-item">
                <div class="accordion-card" data-accordion>
                  <h3 class="card-title">
                      Visi dan Misi
                  </h3>
                  <p class="accordion-content" id="accordionContent" style="display: none;">
                  <?php
                          $q = mysqli_query($link, "SELECT id_about, visi, misi, judul_about, isi_about, foto_about FROM about ORDER BY id_about DESC LIMIT 1"); 
                          while ($d = mysqli_fetch_row($q)) {
                              echo $d[1];
                          }
                          ?>
                  </p>
                </div>
            </li>
            
            <li class="about-item">
                <div class="accordion-card" data-accordion>
                  <h3 class="card-title">
                      Tujuan
                  </h3>
                  <p class="accordion-content" id="accordionContent" style="display: none;">
                  <?php
                          $q = mysqli_query($link, "SELECT id_about, visi, misi, judul_about, isi_about, foto_about FROM about ORDER BY id_about DESC LIMIT 1"); 
                          while ($d = mysqli_fetch_row($q)) {
                              echo $d[2];
                          }
                          ?>
                  </p>
                </div>
            </li>        
            </ul>
          </div>
        </div>
        </div>
      </section>

      <!-- #FEATURE  -->

      <section class="feature" id="profil" aria-labelledby="feature-label">
        <div class="abt-container">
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
        </div>
      </section>

    <!-- Akhir Profil-->
      <!--  #TANAMAN   -->

      <section class="section service" id="tanaman" aria-labelledby="service-label" style="margin-bottom:10px;">
        <div class="container">
          <h2 class="h2 section-title">
            TANAMAN AKUATIK
          </h2>
          <ul class="grid-list">
          <li>
              <div class="service-card">

                <h3 class="h4 card-title">Tanaman Akuatik Kalimantan</h3>

                <?php
                  $q=mysqli_query($link, "SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data ORDER BY id ASC limit 1");
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="wow fadeInUp" data-wow-delay="0.3s">
                    <div class="text-left">
                      <a class="am" href="../plannt.php" data-toggle="tab">Buchepalandra, sp.</a>
                    </div>
                    <a class="am text-left" data-toggle="tab" dt-id="<?php echo $d[0] ?>"><?php 
                      echo "<img src='../aquadmin/foto/$d[17]' style='display: block; margin: 0 auto;' width=200; height=200;>";
                    ?></a>
                  </div>
                  <?php 
                  }
                ?>
                <!-- <a href="#" class="btn-text">
                  <span class="span"></span>
                  <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                </a> -->
              </div>
            </li>


            <li>
              <div class="service-card">

                <h3 class="h4 card-title">Tanaman Akuatik Sulawesi</h3>

                <?php
                  $q=mysqli_query($link, "SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi ORDER BY id_sulawesi ASC limit 1");
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="wow fadeInUp" data-wow-delay="0.3s">
                      <br>
                    <a class="am text-left" data-toggle="tab" dataa-id="<?php echo $d[0] ?>"><?php 
                      echo "<img src='assets/images/56pp.jpg' style='display: block; margin: 0 auto;' width=200; height=200; >";
                    ?></a>
                  </div>
                  <?php 
                  }
                ?>
              </div>
            </li>

            <li>
              <div class="service-card">

                <h3 class="h4 card-title">Tanaman Akuatik Komersial</h3>

                <?php
                  $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia ORDER BY id_dunia ASC limit 1"); 
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="wow fadeInDown text-left" data-wow-delay="0.3s">
                    <div class="text-left" id="plant">
                      <a class="am" href="" data-toggle="tab"></a>
                    </div>
                    <a class="am text-left" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php 
                      echo "<img src='assets/images/acmella.jpg' style='display: block; margin: 0 auto;' width=200; height=200; >";
                    ?></a>
                  </div>
                  <?php 
                  }
                ?>
                <!-- <a href="#" class="btn-text">
                  <span class="span"></span>
                  <ion-icon name="arrow-forward-outline" aria-hidden="true"></ion-icon>
                </a> -->
              </div>
            </li>
          </ul>

        </div>
      </section>

      <!-- Galeri -->
    <section id="galeri" class="section-padding-galeri">
      <div class="container">
        <div class="section-header text-center">
          <h2 class="h2 section-title wow fadeInDown" data-wow-delay="0.3s" style="text-align: center;">Galeri</h2>
          <br>
        </div>
        <!-- Isi Galeri -->
        <div id="portofolios" class="row">
          <div class="portfolio-item">
            <div class="shot-item">
              <div class="row">
                <?php
                  $q=mysqli_query($link, "SELECT id_galeri,judul,video FROM galeri");
                  while($d=mysqli_fetch_row($q)) {?>
                  <div class="col-lg-3 col-md-3 col-xs-12 wow fadeInLeft" id="ini" data-wow-delay="0.3s">
                      <iframe frameborder="0" scrolling="no" marginheight="0" marginwidth="0"width="249.20000000000002" height="140" type="text/html" src="<?php echo $d['2'];?>?autoplay=0&fs=0&iv_load_policy=3&showinfo=0&rel=0&cc_load_policy=0&start=0&end=0&origin=https://youtubeembedcode.com"><div><small><a href="https://youtubeembedcode.com/de/">youtubeembedcode.com/de/</a></small></div><div><small><a href="http://add-link-exchange.com">visit this link</a></small></div></iframe>
                  </div>
                  <?php 
                  }
                ?> 
              </div>               
            </div>
          </div>
        </div>
        <!-- Isi Galeri Ends -->
      </div>
      <br>
    </section>
    <!-- Akhir Galeri -->  

      
      <!-- #BERITA  -->
      <section class="section project" id="berita" aria-labelledby="project-label">
        <div class="container">
          <!-- <p class="section-subtitle" id="project-label">Case Studies</p> -->
          <h2 class="h2 section-title">
            BERITA TERKINI
          </h2>
          <ul class="grid-list">
            <li>
              <div class="project-card">
                
                  <?php
                      $q=mysqli_query($link,"SELECT id_artikel, judul, tanggal, isi, foto FROM artikel ORDER BY id_artikel ASC LIMIT 1"); 
                      $d=mysqli_fetch_row($q);
                  ?>

                <figure class="card-banner img-holder" style="--width: 560; --height: 350;">
                      <a href="" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php echo "<img src='../aquadmin/foto/$d[4]'width=450; height=300;>";?></a>
                </figure>

                <div class="card-content">
                  
                  <h3 class="h3">
                  </h3>
                  <div class="col-md-4 blog-item-wrapper wow fadeInLeft" data-wow-delay="0.3s">
                      <div class="blog-item-text" id="judul"> 
                          <h3><a href="" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php echo $d['1'];?></a></h3>
                          <p><?php echo substr($d['3'],0,150);?>...</p>
                      </div>
                  </div>

                  <ul class="card-meta-list">

                    <li class="card-meta-item">
                      <ion-icon name="document-text-outline" aria-hidden="true"></ion-icon>

                      <span class="meta-text">Berita</span>
                    </li>
                  </ul>
                </div>
              </div>
            </li>

            <li>
            <div class="project-card">
                <?php
                    $q=mysqli_query($link,"SELECT id_artikel, judul, tanggal, isi, foto FROM artikel ORDER BY id_artikel ASC LIMIT 1, 1"); 
                    $d=mysqli_fetch_row($q);
                ?>
              <figure class="card-banner img-holder" style="--width: 560; --height: 350;">
                    <a href="" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php echo "<img src='../aquadmin/foto/$d[4]'width=450; height=300;>";?></a>
              </figure>

              <div class="card-content">
                
                <h3 class="h3">
                </h3>
                <div class="col-md-4 blog-item-wrapper wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="blog-item-text" id="judul"> 
                        <h3><a href="" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php echo $d['1'];?></a></h3>
                        <p><?php echo substr($d['3'],0,150);?>...</p>
                    </div>
                </div>

                <ul class="card-meta-list">

                  <li class="card-meta-item">
                    <ion-icon name="document-text-outline" aria-hidden="true"></ion-icon>

                    <span class="meta-text">Berita</span>
                  </li>
                </ul>
              </div>
            </div>
            </li>

            <li>
            <div class="project-card">
                <?php
                    $q=mysqli_query($link,"SELECT id_artikel, judul, tanggal, isi, foto FROM artikel ORDER BY id_artikel ASC LIMIT 2, 1"); 
                    $d=mysqli_fetch_row($q);
                ?>
              <figure class="card-banner img-holder" style="--width: 560; --height: 350;">
                    <a href="" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php echo "<img src='../aquadmin/foto/$d[4]'width=450; height=300;>";?></a>
              </figure>

              <div class="card-content">
                <h3 class="h3">
                </h3>
                <div class="col-md-4 blog-item-wrapper wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="blog-item-text" id="judul"> 
                        <h3><a href="" data-toggle="tab" data-id="<?php echo $d[0] ?>"><?php echo $d['1'];?></a></h3>
                        <p><?php echo substr($d['3'],0,150);?>...</p>
                    </div>
                </div>
                <ul class="card-meta-list">
                  <li class="card-meta-item">
                    <ion-icon name="document-text-outline" aria-hidden="true"></ion-icon>
                    <span class="meta-text">Berita</span>
                  </li>
                </ul>
              </div>
            </div>
            </li>
          </ul>
        </div>
      </section>
  </main>


  <!-- #FOOTER -->  
  <footer class="footer" id="foot">
    <!-- <div class="waves">
      <div class="wave" id="wave1"></div>
      <div class="wave" id="wave2"></div>
      <div class="wave" id="wave3"></div>
      <div class="wave" id="wave4"></div>
    </div> -->
    <div class="container-footer">
    <div class="copyright-column">
        <p style="font-size: 16px">&copy;2024 | All Rights Reserved<p>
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

  <!-- custom js link  -->
  <script src="./assets/js/script.js"></script>

  <!-- ionicon -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>