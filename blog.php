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
    .navbar {
      background-color: transparent; /* Navbar transparan saat tidak di-scroll */
      transition: background-color 0.3s ease-in-out; /* Transisi warna latar belakang */
    }
    .navbar.scrolled {
      background-color: white; /* Warna latar belakang putih saat di-scroll */
      box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Shadow untuk navbar */
    }
    .body {
      background-size: 1200px;
      color:black;
    }
    #blog-single {
      box-shadow: 30px 30px 30px;
    }
    .post-content{
        padding-top:150px;
        padding-bottom:30px;
        padding-left:50px;
        padding-right:50px;
    }
    .post-thumb{
        padding-top:0;
        padding-bottom:30px;
        padding-left:50px;
        padding-right:50px;
    }
    .post{
        padding-left:50px;
        padding-right:50px;
        padding-bottom:50px;
    }
    .content {
        padding-top:70px;
        padding-bottom:30px;
        padding-left:50px;
        padding-right:50px;
        color: black;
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
            $id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_GET['pk']) ? intval($_GET['pk']) : 0);
            if ($id > 0) {
                $q = mysqli_query($link, "SELECT id_artikel, judul, tanggal, isi, foto FROM artikel WHERE id_artikel='$id' LIMIT 1");
                $d = mysqli_fetch_row($q);
            }
            if (empty($d)) {
                $q = mysqli_query($link, "SELECT id_artikel, judul, tanggal, isi, foto FROM artikel ORDER BY id_artikel ASC LIMIT 1"); 
                $d = mysqli_fetch_row($q);
            }
            ?>
                <div class="container">
                    <div class="content">
                        <h1><?php echo $d['1']; ?></h1>
                        <p><?php echo $d['2']; ?></p>
                    </div>
                    <div class="post-thumb">
                        <?php
                        echo "<img src='aquadmin/foto/$d[4]' class=img-responsive width=50px;>"; 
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
  </body>
  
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
                   console.log("cek: "+d.isi);
                })
                .fail(function(msg){
                    console.log(msg);
                })
                });
        });
    </script>

</html>