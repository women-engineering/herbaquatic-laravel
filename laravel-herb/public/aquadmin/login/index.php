<?php
session_start();
if(empty($_SESSION['user'])) header("location:../index.php");

//echo 'Koneksi berhasil';
include "../assets/fungsi.php";    
include "../assets/view.php";
$dna= new dna;
$link=$dna->koneksi();
$currentPage = $_GET['halaman'] ?? 'home';
$isDataTanaman = in_array($currentPage, ['data', 'input', 'editdata', 'datasulawesi', 'input_sulawesi', 'editdatasulawesi', 'datadunia', 'inputdunia', 'editdatadunia', 'datagulma', 'inputgulma', 'editgulma', 'datasenyawa', 'inputsenyawa', 'editsenyawa']);
$isCetak = in_array($currentPage, ['cetak', 'cetakdata', 'cetakk', 'cetakkk', 'cetakgulma']);
$isMaster = in_array($currentPage, ['master', 'namaspesies', 'ujungdaun', 'tepidaun', 'permukaan', 'dudukan', 'pangkal', 'bentuk', 'tulang']);
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23082B1E'/><g transform='translate(6 6) scale(0.833)' fill='none' stroke='%23E9EFEA' stroke-width='2.1' stroke-linecap='round' stroke-linejoin='round'><path d='M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z'/><path d='M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12'/></g></svg>">
    <title>Admin Panel — Herbaquatic Indonesia</title>
    <!-- GOOGLE FONTS: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- BOOTSTRAP STYLES-->
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <!-- FONTAWESOME STYLES-->
    <link href="../assets/css/font-awesome.css" rel="stylesheet">
    <!-- MORRIS CHART STYLES-->
    <link href="../assets/js/morris/morris-0.4.3.min.css" rel="stylesheet">
    <!-- CUSTOM STYLES-->
    <link href="../assets/css/custom.css?v=<?php echo file_exists('../assets/css/custom.css') ? filemtime('../assets/css/custom.css') : time(); ?>" rel="stylesheet">
    <script src="../assets/jquery-3.3.1.min.js"></script>
    <script type="text/javascript" src="../ckeditor/ckeditor.js"></script>
    <!-- BOOTSTRAP SCRIPTS -->
    <script src="../assets/js/bootstrap.min.js"></script>
    <!-- METISMENU SCRIPTS -->
    <script src="../assets/js/jquery.metisMenu.js"></script>
    <!-- MORRIS CHART SCRIPTS -->
    <script src="../assets/js/morris/raphael-2.1.0.min.js"></script>
    <script src="../assets/js/morris/morris.js"></script>
    <!-- CUSTOM SCRIPTS -->
    <script src="../assets/js/custom.js"></script>
</head>
<body>
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-cls-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">
                    <span class="brand-leaf-badge" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </span>
                    <span class="brand-name-wrap">
                        <span class="brand-main">Herbaquatic</span>
                        <span class="brand-tag">ADMIN PANEL</span>
                    </span>
                </a>
                <div class="navbar-right">
                    <?php if ($currentPage === 'home'): ?>
                    <a href="../../" target="_blank" rel="noopener" class="btn-top-website" title="Buka Halaman Website Publik">
                        <i class="fa fa-external-link"></i>
                        <span>Lihat Website</span>
                    </a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-info square-btn-adjust">
                        <i class="fa fa-sign-out"></i> Logout
                    </a>
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse" aria-label="Toggle navigation">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
            </div>
        </nav>
        <!-- /. NAV TOP  -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li class="sidebar-profile-card">
                        <div class="sidebar-avatar">
                            <i class="fa fa-user"></i>
                        </div>
                        <div class="sidebar-user-meta">
                            <div class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['user'] ?? 'Administrator', ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="sidebar-user-role"><span class="status-dot"></span> Pengelola CMS</div>
                        </div>
                    </li>
                    <li><a class="<?php echo $currentPage === 'home' ? 'active-menu' : ''; ?>" href="index.php?halaman=home"><i class="fa fa-dashboard fa-fw"></i>Dashboard</a></li>
                    <li class="<?php echo $isDataTanaman ? 'active' : ''; ?>">
                        <a href="#"><i class="fa fa-leaf fa-fw"></i>Data Tanaman<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li><a class="<?php echo in_array($currentPage, ['data','input','editdata']) ? 'active-menu' : ''; ?>" href="index.php?halaman=data">Data Tanaman Kalimantan</a></li>
                            <li><a class="<?php echo in_array($currentPage, ['datasulawesi','input_sulawesi','editdatasulawesi']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datasulawesi">Data Tanaman Sulawesi</a></li>
                            <li><a class="<?php echo in_array($currentPage, ['datadunia','inputdunia','editdatadunia']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datadunia">Data Tanaman Dunia</a></li>
                            <li><a class="<?php echo in_array($currentPage, ['datagulma','inputgulma','editgulma']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datagulma">Data Gulma</a></li>
                            <li><a class="<?php echo in_array($currentPage, ['datasenyawa','inputsenyawa','editsenyawa']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datasenyawa">Data Senyawa Tanaman</a></li>
                        </ul>
                    </li>
                    <li><a class="<?php echo in_array($currentPage, ['beranda','inputslide','editslide']) ? 'active-menu' : ''; ?>" href="index.php?halaman=beranda"><i class="fa fa-home fa-fw"></i>Kelola Beranda</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['kelolatentang','tentang']) ? 'active-menu' : ''; ?>" href="index.php?halaman=kelolatentang"><i class="fa fa-info-circle fa-fw"></i>Tentang Kami</a></li>
                    <li><a class="<?php echo $currentPage === 'visimisi' ? 'active-menu' : ''; ?>" href="index.php?halaman=visimisi"><i class="fa fa-bullseye fa-fw"></i>Visi &amp; Misi</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['datamember','inputmember','editmember']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datamember"><i class="fa fa-users fa-fw"></i>Data Member</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['dataartikel','artikel','editartikel']) ? 'active-menu' : ''; ?>" href="index.php?halaman=dataartikel"><i class="fa fa-newspaper-o fa-fw"></i>Data Berita</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['datablog','inputblog','editblog']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datablog"><i class="fa fa-book fa-fw"></i>Blog / Cerita</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['datagaleri','galeri']) ? 'active-menu' : ''; ?>" href="index.php?halaman=datagaleri"><i class="fa fa-photo fa-fw"></i>Galeri</a></li>
                    <li class="<?php echo $isCetak ? 'active' : ''; ?>">
                        <a href="#"><i class="fa fa-print fa-fw"></i>Cetak QR Code<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li><a class="<?php echo $currentPage === 'cetak' ? 'active-menu' : ''; ?>" href="index.php?halaman=cetak">Cetak Tanaman Kalimantan</a></li>
                            <li><a class="<?php echo $currentPage === 'cetakk' ? 'active-menu' : ''; ?>" href="index.php?halaman=cetakk">Cetak Tanaman Sulawesi</a></li>
                            <li><a class="<?php echo $currentPage === 'cetakkk' ? 'active-menu' : ''; ?>" href="index.php?halaman=cetakkk">Cetak Tanaman Dunia</a></li>
                            <li><a class="<?php echo $currentPage === 'cetakgulma' ? 'active-menu' : ''; ?>" href="index.php?halaman=cetakgulma">Cetak Tanaman Gulma</a></li>
                        </ul>
                    </li>
                    <li class="<?php echo $isMaster ? 'active' : ''; ?>">
                        <a href="#"><i class="fa fa-database fa-fw"></i>Data Master (Kalimantan)<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li><a class="<?php echo $currentPage === 'namaspesies' ? 'active-menu' : ''; ?>" href="index.php?halaman=namaspesies">Nama Spesies</a></li>
                            <li><a class="<?php echo $currentPage === 'ujungdaun' ? 'active-menu' : ''; ?>" href="index.php?halaman=ujungdaun">Ujung Daun</a></li>
                            <li><a class="<?php echo $currentPage === 'tepidaun' ? 'active-menu' : ''; ?>" href="index.php?halaman=tepidaun">Tepi Daun</a></li>
                            <li><a class="<?php echo $currentPage === 'permukaan' ? 'active-menu' : ''; ?>" href="index.php?halaman=permukaan">Permukaan Daun</a></li>
                            <li><a class="<?php echo $currentPage === 'dudukan' ? 'active-menu' : ''; ?>" href="index.php?halaman=dudukan">Dudukan Daun</a></li>
                            <li><a class="<?php echo $currentPage === 'pangkal' ? 'active-menu' : ''; ?>" href="index.php?halaman=pangkal">Pangkal Daun</a></li>
                            <li><a class="<?php echo $currentPage === 'bentuk' ? 'active-menu' : ''; ?>" href="index.php?halaman=bentuk">Bentuk Daun</a></li>
                            <li><a class="<?php echo $currentPage === 'tulang' ? 'active-menu' : ''; ?>" href="index.php?halaman=tulang">Tulang Daun</a></li>
                        </ul>
                    </li>
                    <li><a class="<?php echo in_array($currentPage, ['useraccount','inputuseraccount','edituseraccount']) ? 'active-menu' : ''; ?>" href="index.php?halaman=useraccount"><i class="fa fa-user-circle fa-fw"></i>User Account</a></li>
                </ul>
            </div>
        </nav>
        <!-- /. NAV SIDE  -->

        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                    <?php
                        if (isset($_GET['halaman'])) {
                            if($_GET['halaman']=='home') {
                                home();
                            }
                            elseif($_GET['halaman']=='data') {
                                data();
                            }
                            elseif($_GET['halaman']=='input') {
                                input();
                            }
                            elseif($_GET['halaman']=='editdata') {
                                editdata();
                            }
                            elseif($_GET['halaman']=='datasulawesi') {
                                datasulawesi();
                            }
                            elseif($_GET['halaman']=='input_sulawesi') {
                                input_sulawesi();
                            }
                            elseif($_GET['halaman']=='editdatasulawesi') {
                                editdatasulawesi();
                            }
                            elseif($_GET['halaman']=='datadunia') {
                                datadunia();
                            }
                            elseif($_GET['halaman']=='inputdunia') {
                                inputdunia();
                            }
                            elseif($_GET['halaman']=='editdatadunia') {
                                editdatadunia();
                            }
                            elseif($_GET['halaman']=='datagulma') {
                                datagulma();
                            }
                            elseif($_GET['halaman']=='inputgulma') {
                                inputgulma();
                            }
                            elseif($_GET['halaman']=='editgulma') {
                                editgulma();
                            }
                            elseif($_GET['halaman']=='datasenyawa') {
                                datasenyawa();
                            }
                            elseif($_GET['halaman']=='inputsenyawa') {
                                inputsenyawa();
                            }
                            elseif($_GET['halaman']=='editsenyawa') {
                                editsenyawa();
                            }
                            elseif($_GET['halaman']=='dataartikel') {
                                dataartikel();
                            }
                            elseif($_GET['halaman']=='artikel') {
                                artikel();
                            }
                            elseif($_GET['halaman']=='editartikel') {
                                editartikel();
                            }
                            elseif($_GET['halaman']=='datablog') {
                                datablog();
                            }
                            elseif($_GET['halaman']=='inputblog') {
                                inputblog();
                            }
                            elseif($_GET['halaman']=='editblog') {
                                editblog();
                            }
                            elseif($_GET['halaman']=='cetak') {
                                cetak();
                            }
                            elseif($_GET['halaman']=='cetakdata') {
                                cetakdata();
                            }
                            elseif($_GET['halaman']=='cetakgulma') {
                                require_once __DIR__ . '/../assets/gulma_helper.php';
                                admin_cetakgulma();
                            }
                            elseif($_GET['halaman']=='profil' || $_GET['halaman']=='editprofil') {
                                echo "<script>window.location.replace('index.php?halaman=beranda');</script>";
                                exit;
                            }
                            elseif($_GET['halaman']=='karakter') {
                                karakter();
                            }
                            elseif($_GET['halaman']=='input_karakter') {
                                input_karakter();
                            }
                            elseif($_GET['halaman']=='master') {
                                master();
                            }
                            elseif($_GET['halaman']=='namaspesies') {
                                namaspesies();
                            }
                            elseif($_GET['halaman']=='ujungdaun') {
                                ujungdaun();
                            }
                            elseif($_GET['halaman']=='tepidaun') {
                                tepidaun();
                            }
                            elseif($_GET['halaman']=='permukaan') {
                                permukaan();
                            }
                            elseif($_GET['halaman']=='dudukan') {
                                dudukan();
                            }
                            elseif($_GET['halaman']=='pangkal') {
                                pangkal();
                            }
                            elseif($_GET['halaman']=='bentuk') {
                                bentuk();
                            }
                            elseif($_GET['halaman']=='tulang') {
                                tulang();
                            }
                            elseif($_GET['halaman']=='useraccount') {
                                useraccount();
                            }
                            elseif($_GET['halaman']=='inputuseraccount') {
                                inputuseraccount();
                            }
                            elseif($_GET['halaman']=='edituseraccount') {
                                edituseraccount();
                            }
                            elseif($_GET['halaman']=='datagaleri') {
                                datagaleri();
                            }
                            elseif($_GET['halaman']=='galeri') {
                                galeri();
                            }
                            elseif($_GET['halaman']=='cetakk') {
                                cetakk();
                            }
                            elseif($_GET['halaman']=='cetakkk') {
                                cetakkk();
                            }
                            elseif($_GET['halaman']=='datamember') {
                                datamember();
                            }
                            elseif($_GET['halaman']=='inputmember') {
                                inputmember();
                            }
                            elseif($_GET['halaman']=='editmember') {
                                editmember();
                            }
                            elseif($_GET['halaman']=='beranda') {
                                kelolaberanda();
                            }
                            elseif($_GET['halaman']=='inputslide') {
                                inputslide();
                            }
                            elseif($_GET['halaman']=='editslide') {
                                editslide();
                            }
                            elseif($_GET['halaman']=='visimisi') {
                                kelolavisimisi();
                            }
                            elseif($_GET['halaman']=='kelolatentang' || $_GET['halaman']=='tentang') {
                                kelolatentang();
                            }
                        }
                        else {
                            home();
                        }
                    ?>
                    </div>
                </div>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER  -->
</body>
</html>
