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
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" type="image/x-icon" href="/aquadmin/images/favicon1.ico">
    <title>Berita</title>
    <!-- google font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="aset/css/bootstrap.min.css" >
    <!-- Icon -->
    <link rel="stylesheet" href="aset/fonts/line-icons.css">
    <!-- Slicknav -->
    <link rel="stylesheet" href="aset/css/slicknav.css">
    <!-- Owl carousel -->
    <link rel="stylesheet" href="aset/css/owl.carousel.min.css">
    <link rel="stylesheet" href="aset/css/owl.theme.css">
    
    <link rel="stylesheet" href="aset/css/magnific-popup.css">
    <link rel="stylesheet" href="aset/css/nivo-lightbox.css">
    <!-- Animate -->
    <link rel="stylesheet" href="aset/css/animate.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="aset/css/main.css">
    <!-- Responsive Style -->
    <link rel="stylesheet" href="aset/css/responsive.css">

  </head>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }
    .navbar {
      background-color: transparent;
      transition: all 0.4s ease-in-out;
    }
    .navbar.scrolled {
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    }
    .body {
      background-size: 1200px;
      color:black;
    }
    #blog-single {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.08);
      margin-top: 120px;
      margin-bottom: 50px;
      overflow: hidden;
    }
    .post-content{
        padding: 50px;
    }
    .post-thumb{
        padding: 0 50px 30px;
        text-align: center;
    }
    .post-thumb img {
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        max-width: 100%;
        height: auto;
    }
    .post{
        padding: 0 50px 50px;
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4a5568;
    }
    .content {
        padding: 50px 50px 30px;
        color: #1a202c;
        font-weight: 700;
        font-size: 2.2rem;
        text-align: center;
    }
    .img-responsive {
    width:100%;
    height:auto;
    }

    .centertext {
      display: flex;
      justify-content: center;
      align-items: center;
    }
a{
    color: black;
    font-size: 20px;
}
  </style>
  <body>
       <!-- Header Section Start -->
    <header id="hero-area">    
      <!-- Navbar Start -->
      <nav class="navbar navbar-expand-md bg-inverse fixed-top scrolling-navbar">
        <div class="container">
          <!-- Brand and toggle get grouped for better mobile display -->
          <a href="index.php" class="navbar-brand"><img src="images/indo.png" width="50px" alt=""></a>
          <li class="nav-item">
                <h6><a class="nav-link" href="index.php">Home</a></h6>
              </li> 
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <i class="lni-menu"></i>
          </button>
          <div class="collapse navbar-collapse menu-white" id="navbarCollapse">
            <ul class="navbar-nav mr-auto w-100 justify-content-end clearfix">
                 
            </ul>
          </div>
        </div>
      </nav>               
    </header>
    <!-- Header Section End --> 


    <!-- Blog Section Start  -->
    <div id="blog-single">
        <div class="container">
            <div class="blog-post">
                <?php
                    $q=mysqli_query($link,"SELECT id_artikel, judul, tanggal, isi, foto FROM artikel ORDER BY id_artikel ASC LIMIT 1, 1"); 
                    $d=mysqli_fetch_row($q);
                ?>
                <div class="container">
                    <div class="content">
                    <?php echo $d['1'];?>
                    </div>
                    <div class="post-thumb">
                        <?php
                        echo "<img src='aquadmin/foto/$d[4]' class='img-responsive'>"; 
                        ?>
                    </div>
                    <div class="post">
                    <p><?php echo ($d['3']);?></p>
                    </div>
                </div>
            </div>
        </div>
      </div>
          
    </div>
    <!-- Blog Section End  -->

    <!-- Copyright Section Start -->
    <div class="copyright">
        <div class="social-icon text-center">
          <p style="justify-content: center; align-items: center;">© 2024 | All Rights Reserved</a></p>
        </div>
    </div>
    <!-- Copyright Section End -->
    <script>
    $(document).ready(function() {
      $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
          $('.navbar').addClass('scrolled');
        } else {
          $('.navbar').removeClass('scrolled');
        }
      });
    });
  </script>
  </body>
</html>