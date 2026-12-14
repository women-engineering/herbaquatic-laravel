<?php
    include "aset/fungsi.php";
    $dna = new dna;
    $link = $dna->koneksi();
    
    if (isset($_GET['keyword'])) {
        $keyword = $_GET['keyword'];
    } else {
        $keyword = ''; 
    }
    
    $semuadata = array();
    $stmt = $link->prepare("SELECT * FROM data WHERE nama_daun LIKE ?");
    $keyword_like = "%$keyword%";
    $stmt->bind_param('s', $keyword_like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($pecah = $result->fetch_assoc()) {
        $semuadata[] = $pecah;
    }

    $stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
    <link rel="shortcut icon" type="image/x-icon" href="aquadmin/images/favicon1.ico">
	<title>Tumbuhan Akuatik</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link href="css/reset.css" rel="stylesheet"/>
    <link href="http://fonts.googleapis.com/css?family=Lato:100,300,400,700" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/fontello/css/fontello.css" rel="stylesheet">
    <link href="css/jquery.bxslider.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Righteous&display=swap" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</head>
<style>

    h2{
        font-family: 'Righteous', cursive;
        color: black;
        
    }
    
    body{
        background-color:#E4F6DF;
        max-width:3600px;
        height:auto;
        background-size: cover;
    }
    #box{
        background-color:#9DB995;
        margin-top: 30px;
        margin-bottom: 30px;
        padding: 60px;
        border-radius: 5px;
        font-size: 16px;
    }

    .foot{
        padding:10px;
        background: #34363a;
        border-radius: 5px;
        font-size: 20px;
    }

    .am{
        margin-top: 30px;
    }
    .nama{
        color:black;
    }
</style>
<body>
<div class="container-fluid">
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
        <a class="navbar-brand" href="plannt.php"><i class="fa fa-arrow-left" aria-hidden="true" title="Back" style="font-size:25px"></i></a>
    </nav>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
            <?php
            if(isset($_GET['p'])) {
                $p=$_GET['p'];
                $pk=$_GET['pk'];
                if($p=='pl') {
                $q=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id_spesies='$pk' limit 1"); 
                while($d=mysqli_fetch_row($q)) {?>
                <h2 style="margin-top:10px;" dt-id="<?php echo $d[0] ?>">Tumbuhan Kalimantan 
                <br><?php    
                $dna=new dna;
                $spesies=$dna->spesies($d['2']);
                echo "$spesies";}}}
                ?></h2>
            </div>
            <div class="col-md-1"></div>
            <div class="col-md-4">
                <br><br>
                <form class="form-inline my-2 my-lg-0"action="tanaman.php" method="get">
                    <input class="form-control mr-sm-2" type="search" placeholder="Cari Tumbuhan" aria-label="Search" class="search-text" name="keyword">
                    
                    <button type="submit" class="btn btn-dark" name="cari" id="search-button">Cari</button>
                </form> 
            </div>
            <hr>
        </div>
        <div class="row" id="box">
            <?php if(empty($semuadata)): ?>
                <div class="alert alert-danger" style="font-size:16px;">Tumbuhan <?php echo $keyword?><strong> tidak ditemukan</strong>.</div>
            <?php endif ?>
            
            <?php
                if(!isset($_GET['cari'])){
                    if(isset($_GET['p'])) {
                        $p=$_GET['p'];
                        $pk=$_GET['pk'];
                        if($p=='pl') {
                        $q=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id_spesies='$pk' ORDER BY nama_daun ASC"); 
                        while($d=mysqli_fetch_row($q)) {?>
                    
                            <a href="" class="am" data-toggle="tab" dt-id="<?php echo $d[0] ?>">
                        <div class="col-md-3" id="leaf">    
                                <?php echo "<img src='aquadmin/foto/$d[17]'width=130>","<BR>";?>
                            </a>
                            <br>
                        </div>
                        <div class="col-md-9" id="leaf">
                            <h3><a href="" class="nama" data-toggle="tab" dt-id="<?php echo $d[0] ?>"><?php echo "$d[1]";?></a></h3>
                        </div>
                <?php
                }}}}
            ?>
            <?php if (isset($_GET['cari'])): ?>
            <?php $cari = $_GET['cari']; ?>
            <?php foreach ($semuadata as $key => $isi): ?>
                <a href="" class="am" data-toggle="tab" dt-id="<?php echo $isi['id']; ?>">
                    <div class="col-md-3" id="leaf">
                        <?php echo "<img src='aquadmin/foto/{$isi['foto']}' width=130><br>"; ?>
                    </div>
                    <div class="col-md-9" id="leaf">
                        <h3><a href="" class="nama" data-toggle="tab" dt-id="<?php echo $isi['id']; ?>"><?php echo $isi['nama_daun']; ?></a></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
          
    </div>
    <div class="row">  
            <div class="col-md-12 col-sm-12  feature-bg">
                <div class="foot text-center">
                <p>© 2024 | All Rights Reserved</a></p>
                </div>
            </div>
        </div>
</div>


    <script language="javascript">
        $(document).ready(function(e){
            $("#leaf a").click(function(e){
                pk=$(this).attr('dt-id');
                console.log("klik tumbuhan dengan pk: "+pk);
                window.location.href ="leaf.php?p=leaf&pk="+pk;
            $.ajax({
                url:"aset/proses.php",
                type:"POST",
                data:"p=leaf&pk="+pk,
                dataType:"json"
            })
            .done(function(d){
                console.log("cek: "+d.nama_daun);
                // $("#tampil").empty();
                // $("#tampil").append(d.nama_daun,d.id_spesies,d.ukuran_lebar);
            })
            .fail(function(msg){
                console.log(msg);
            })    
            });
        });
    </script>
</body>
</html>