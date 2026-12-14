<?php
    include "aset/fungsi.php";
    $dna=new dna;
    $link=$dna->koneksi();
    
    $keyword=$_GET["keyword"];
    $semuadata=array();
    $ambil=$link->query("SELECT * FROM dunia WHERE commoname LIKE '%$keyword%'");
    while($pecah=$ambil->fetch_assoc())
    {
        $semuadata[]=$pecah;
    }
?>
<!doctype html>
<html lang="en">
<head>
    <link rel="shortcut icon" type="image/x-icon" href="aquadmin/images/favicon1.ico">
	<title>Tanaman Akuatik</title>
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
        background-color:#F5F5F5;
        max-width:3600px;
        height:auto;
        background-size: cover;
    }
    #box{
        background-color:#9ACD32;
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
        <!-- Brand/logo -->
        <a class="navbar-brand" href="index.php#team"><i class="fa fa-arrow-left" aria-hidden="true" title="Back" style="font-size:25px"></i></a>
    </nav>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h2 style="margin-top:10px;">Tanaman Komersial</h2>
            </div>
            <div class="col-md-1"></div>
            <div class="col-md-4">
                <form class="form-inline my-2 my-lg-0"action="tanamaan.php" method="get">
                    <input class="form-control mr-sm-2" type="search" placeholder="Cari Tanaman" aria-label="Search" class="search-text" name="keyword">
                    
                    <button type="submit" class="btn btn-dark" name="cari" id="search-button">Cari</button>
                </form> 
            </div>
            <hr>
        </div>
        <div class="row" id="box">
            <?php if(empty($semuadata)): ?>
                <div class="alert alert-danger" style="font-size:16px;">Tanaman <?php echo $keyword?><strong> tidak ditemukan</strong>.</div>
            <?php endif ?>
            
            <?php
                if(!isset($_GET['cari'])){
                    $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia ORDER BY commoname ASC"); 
                    while($d=mysqli_fetch_row($q)) {?>
                    
                        <a href="" class="am" data-toggle="tab" dt-id="<?php echo $d[0] ?>">
                    <div class="col-md-3" id="plant">    
                            <?php echo "<img src='aquadmin/foto/$d[7]'width=130; height=130;>","<BR>";?>
                        </a>
                        <br>
                    </div>
                    <div class="col-md-6" id="plant">
                        <h3><a href="" class="nama" data-toggle="tab" dt-id="<?php echo $d[0] ?>"><?php echo "$d[1]";?></a></h3>
                    </div>
                    <div class="col-md-3" id="tampil"></div>
                <?php
                }}
            ?>
            <?php foreach ($semuadata as $key =>$isi):?>
            <?php if(isset($_GET['cari'])){
                $cari=$_GET['cari'];
                ?>
                <a href="" class="am" data-toggle="tab" dt-id="<?php echo $isi[id_dunia] ?>">
                <div class="col-md-3" id="plant">    
                        <?php echo "<img src='aquadmin/foto/$isi[foto]'width=130; height=130;>","<BR>";?>
                    </a>
                    <br>
                </div>
                <div class="col-md-6" id="plant">
                    <h3><a href="" class="nama" data-toggle="tab" dt-id="<?php echo $isi[id_dunia]?>"><?php echo $isi["commoname"]?></a></h3>
                </div>
                <div class="col-md-3" id="tampil"></div>
            <?php
            }?>
            <?php endforeach ?>
        </div>
          
    </div>
    <div class="row">  
            <div class="col-md-12 col-sm-12  feature-bg">
                <div class="foot text-center">
                <p>© 2019 BRBIH Depok. All Rights Reserved</a></p>
                </div>
            </div>
        </div>
</div>


    <script language="javascript">
        $(document).ready(function(e){
            $("#plant a").click(function(e){
                pk=$(this).attr('dt-id');
                console.log("klik tanaman dengan pk: "+pk);
                window.location.href ="leaf.php?p=plant&pk="+pk;
            $.ajax({
                url:"aset/proses.php",
                type:"POST",
                data:"p=plant&pk="+pk,
                dataType:"json"
            })
            .done(function(d){
                console.log("cek: "+d.commoname);
            })
            .fail(function(msg){
                console.log(msg);
            })    
            });
        });
    </script>
</body>
</html>