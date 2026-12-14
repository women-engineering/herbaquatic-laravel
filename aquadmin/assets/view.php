<?php
    function data() { 
?>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        .content {
            max-height: 100px;
            overflow: hidden;
        }
        .show-more {
            cursor: pointer;
            color: blue;
        }
        /* Atur tinggi modal */
    .modal-lg {
        max-width: 80%; /* Sesuaikan dengan kebutuhan Anda */
    }

    /* Atur tinggi konten DNA */
    #dnaContent {
        max-height: 300px; /* Sesuaikan dengan kebutuhan Anda */
        overflow-y: auto; /* Biarkan konten dapat di-scroll jika lebih panjang dari maksimum */
    }
    .pagination {
        display: flex;
        justify-content: right;
        list-style: none;
        padding-right: 30px;
        margin-top: 20px;
    }
    .pagination li {
        margin: 0 5px;
    }
    .pagination a {
        padding: 5px 10px;
        text-decoration: none;
        color: #428bca;
        border: 1px solid #428bca;
        border-radius: 3px;
    }
    .pagination a.active,
    .pagination a:hover {
        background-color: #428bca;
        color: #fff;
        border-color: #428bca;
    }
    
    </style>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {

                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $nama=$_FILES['dna']['name'];
                $lokasi=$_FILES['dna']['tmp_name'];
                move_uploaded_file($lokasi, "../dna/".$nama);
                $kk=fopen("../dna/".$nama,"r");
                $baca=fread($kk,filesize("../dna/".$nama));
                $baca2=preg_replace('/\s+/','',$baca);
                $e=explode("ab1",$baca2);
                $f='ab1';
                $c=count($e);
                //echo "$e[0]";
                $v=ltrim($e[0],'>');
                //echo "$v","$f","&nbsp;";
                for($i=0;$i<$c;$i++) {
                    $d="$e[$i]";
                }
                $x='/([^0-9]+)/';
                $w='/([^A-Z]+)/';
                $y=preg_replace($x,' ',$d);
                $z=preg_replace($w,' ',$d);
                //echo "&nbsp;$y";
                //echo $z;
                fclose($kk);
                
                $id=$_POST['id'];
                $nama_daun=$_POST['nama_daun'];
                $id_spesies=$_POST['id_spesies'];
                $id_ujungdaun=$_POST['id_ujungdaun'];
                $id_tepidaun=$_POST['id_tepidaun'];
                $warna_tua=$_POST['warna_tua'];
                $warna_muda=$_POST['warna_muda'];
                $ukuran_panjang=$_POST['ukuran_panjang'];
                $ukuran_lebar=$_POST['ukuran_lebar'];
                $id_permukaan=$_POST['id_permukaan'];
                $id_dudukan=$_POST['id_dudukan'];
                $id_pangkal=$_POST['id_pangkal'];
                $id_bentuk=$_POST['id_bentuk'];
                $id_tulang=$_POST['id_tulang'];
                
                //echo $nama_daun." ".$id_spesies." ".$id_ujungdaun." ".$id_tepidaun." ".$warna_tua." ".$warna_muda." ".$ukuran_panjang." ".$ukuran_panjang." ".$ukuran_lebar." ".$id_permukaan." ".$id_dudukan." ".$id_pangkal." ".$id_bentuk." ".$id_tulang;
                
                mysqli_query($link,"INSERT INTO data
                (id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto) VALUES 
                ('$id','$nama_daun','$id_spesies','$id_ujungdaun','$id_tepidaun','$warna_tua','$warna_muda','$ukuran_panjang','$ukuran_lebar','$id_permukaan','$id_dudukan','$id_pangkal','$id_bentuk','$id_tulang','$v$f','$y','$z','$foto')");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong>Data Berhasil Masuk
                    </div>";
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong>Data Gagal Masuk
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $nama=$_FILES['dna']['name'];
                $lokasi=$_FILES['dna']['tmp_name'];
                move_uploaded_file($lokasi, "../dna/".$nama);
                $kk=fopen("../dna/".$nama,"r");
                $baca=fread($kk,filesize("../dna/".$nama));
                $baca2=preg_replace('/\s+/','',$baca);
                $e=explode("ab1",$baca2);
                $f='ab1';
                $c=count($e);
                //echo "$e[0]";
                $v=ltrim($e[0],'>');
                //echo "$v","$f","&nbsp;";
                for($i=0;$i<$c;$i++) {
                    $d="$e[$i]";
                }
                $x='/([^0-9]+)/';
                $w='/([^A-Z]+)/';
                $y=preg_replace($x,' ',$d);
                $z=preg_replace($w,' ',$d);
                //echo "&nbsp;$y";
                //echo $z;
                fclose($kk);
                
                $id=$_POST['id'];
                $nama_daun=$_POST['nama_daun'];
                $id_spesies=$_POST['id_spesies'];
                $id_ujungdaun=$_POST['id_ujungdaun'];
                $id_tepidaun=$_POST['id_tepidaun'];
                $warna_tua=$_POST['warna_tua'];
                $warna_muda=$_POST['warna_muda'];
                $ukuran_panjang=$_POST['ukuran_panjang'];
                $ukuran_lebar=$_POST['ukuran_lebar'];
                $id_permukaan=$_POST['id_permukaan'];
                $id_dudukan=$_POST['id_dudukan'];
                $id_pangkal=$_POST['id_pangkal'];
                $id_bentuk=$_POST['id_bentuk'];
                $id_tulang=$_POST['id_tulang'];
                


                mysqli_query($link,"UPDATE data SET
                nama_daun='$nama_daun', id_spesies='$id_spesies', id_ujungdaun='$id_ujungdaun', id_tepidaun='$id_tepidaun', warna_tua='$warna_tua', warna_muda='$warna_muda', ukuran_panjang='$ukuran_panjang', ukuran_lebar='$ukuran_lebar', id_permukaan='$id_permukaan', id_dudukan='$id_dudukan', id_pangkal='$id_pangkal', id_bentuk='$id_bentuk', id_tulang='$id_tulang', nama='$v$f', panjang_dna='$y', dna='$z', foto='$foto' WHERE id='$pk'");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> berhasil diubah....
                    </div>";
                    $nama_daun=''; $id_spesies=''; $id_ujungdaun=''; $id_tepidaun=''; $warna_tua=''; $warna_muda=''; $ukuran_panjang=''; $ukuran_lebar=''; 
                    $id_permukaan='';$id_dudukan=''; $id_pangkal=''; $id_bentuk=''; $id_tulang=''; $nama=''; $y=''; $z=''; $foto='';
                    $val='save';
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> tidak ada perubahan....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM data WHERE id='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id='$pk'");
                $d=mysqli_fetch_row($q);
                $nama_daun=$d[1];
                $id_spesies=$d[2];
                $id_ujungdaun=$d[3];
                $id_tepidaun=$d[4];
                $warna_tua=$d[5];
                $warna_muda=$d[6];
                $ukuran_panjang=$d[7];
                $ukuran_lebar=$d[8];
                $id_permukaan=$d[9];
                $id_dudukan=$d[10];
                $id_pangkal=$d[11];
                $id_bentuk=$d[12];
                $id_tulang=$d[13];
                $nama=$d[14];
                $y=$d[15];
                $z=$d[16];
                $foto=$d[17];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($nama_daun)) $nama_daun='';
            if(empty($id_spesies)) $id_spesies='';
            if(empty($id_ujungdaun)) $id_ujungdaun='';
            if(empty($id_tepidaun)) $id_tepidaun='';
            if(empty($warna_tua)) $warna_tua='';
            if(empty($warna_muda)) $warna_muda='';
            if(empty($ukuran_panjang)) $ukuran_panjang='';
            if(empty($ukuran_lebar)) $ukuran_lebar='';
            if(empty($id_permukaan)) $id_permukaan='';
            if(empty($id_dudukan)) $id_dudukan='';
            if(empty($id_pangkal)) $id_pangkal='';
            if(empty($id_bentuk)) $id_bentuk='';
            if(empty($id_tulang)) $id_tulang='';
            if(empty($nama)) $nama='';
            if(empty($y)) $y='';
            if(empty($z)) $z='';
            if(empty($foto)) $foto='';
        }
    ?>
    <div class="row">
        <div class="col-md-12" id="input">
            <h2>Data Tanaman Kalimantan</h2>
            <h5>KARAKTERISASI DAN ANATOMI TANAMAN KALIMANTAN UNTUK AQUASPACE</h5>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <button class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH DATA</button>
                <?php
                    require_once __DIR__ . '/visibility_helper.php';
                    admin_handle_visibility_toggle($link, 'kalimantan', 'data');
                    admin_render_visibility_button($link, 'kalimantan', 'data');
                ?>
                <a href="../../#jelajahi" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <!-- /. ROW  -->
    <hr />
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Data Tanaman
                </div>
                <div class="panel-body text-center">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="coba" >
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Dagang</th>
                                    <th>Nama Spesies</th>
                                    <th>Bentuk Ujung Daun</th>
                                    <th>Tepi Daun</th>
                                    <th>Warna Daun Tua</th>
                                    <th>Warna Daun Muda</th>
                                    <th>Ukuran Daun Panjang</th>
                                    <th>Ukuran Daun Lebar</th>
                                    <th>Permukaan Daun</th>
                                    <th>Dudukan Daun</th>
                                    <th>Pangkal Daun</th>
                                    <th>Bentuk Daun</th>
                                    <th>Tulang Daun</th>
                                    <th>Nama</th>
                                    <th>Panjang</th>
                                    <th>DNA
                                    <th>Foto</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $jumlahDataPerHalaman=10;
                                    $result=mysqli_query($link,"SELECT * FROM data");
                                    $jumlahData=mysqli_num_rows($result);
                                    $jumlahHalaman=ceil($jumlahData/$jumlahDataPerHalaman);
                                    $halamanAktif=(isset($_GET["page"])) ? $_GET["page"] : 1;
                                    //halamanAktif = 2, awalData = 10
                                    //halamanAktif = 3, awalData = 20
                                    $awalData=($jumlahDataPerHalaman*$halamanAktif)-$jumlahDataPerHalaman;
                                    //var_dump($halamanAktif);

                                    global $link;
                                    $nomor=$awalData + 1;
                                    if(!ISSET($_POST['cari'])) {
                                    $q=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto 
                                                    FROM data ORDER BY nama_daun ASC LIMIT $awalData, $jumlahDataPerHalaman"); 
                                    while($d=mysqli_fetch_array($q)) {
                                        $dna=new dna;
                                        $spesies=$dna->spesies($d['2']);
                                        $ujungdaun=$dna->ujungdaun($d['3']);
                                        $tepidaun=$dna->tepidaun($d['4']);
                                        $permukaandaun=$dna->permukaandaun($d['9']);
                                        $dudukandaun=$dna->dudukandaun($d['10']);
                                        $pangkaldaun=$dna->pangkaldaun($d['11']);
                                        $bentukdaun=$dna->bentukdaun($d['12']);
                                        $tulangdaun=$dna->tulangdaun($d['13']);
                                        // Data DNA
                                        $dna = $d['16'];
                                        // Potong DNA jika lebih dari 10 karakter
                                        if(strlen($dna) > 10) {
                                            $shortened_dna = substr($dna, 0, 10) . "...";
                                            $full_dna = $dna;
                                        } else {
                                            $shortened_dna = $dna;
                                            $full_dna = " ";
                                        }
                                        echo"<tr>
                                            <td>$nomor</td>
                                            <td>$d[1]</td>
                                            <td>$spesies</td>
                                            <td>$ujungdaun</td>
                                            <td>$tepidaun</td>
                                            <td>$d[5]</td>
                                            <td>$d[6]</td>
                                            <td>$d[7]</td>
                                            <td>$d[8]</td>
                                            <td>$permukaandaun</td>
                                            <td>$dudukandaun</td>
                                            <td>$pangkaldaun</td>
                                            <td>$bentukdaun</td>
                                            <td>$tulangdaun</td>
                                            <td>$d[14]</td>
                                            <td>$d[15]</td>
                                                                                 
                                            <td class='content'>
                                                $shortened_dna
                                                <span class='more-content' style='display: none;'>$full_dna</span>
                                                <br>
                                                <span class='show-more'>Show More</span>
                                            </td>
                                            <td>
                                                <img src='../foto/$d[17]' width=100>
                                            </td>
                                            <td>
                                                <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                            </td>
                                        </tr>";
                                        $nomor++;
                                    }}?>
                                    <?php
                                        if (isset($_POST['cari'])) {
                                            $search = $_POST['search'];
                                            $q = mysqli_query($link, "SELECT id, nama_daun, id_spesies, id_ujungdaun, id_tepidaun, warna_tua, warna_muda, ukuran_panjang, ukuran_lebar, id_permukaan, id_dudukan, id_pangkal, id_bentuk, id_tulang, nama, panjang_dna, dna, foto 
                                                FROM data  WHERE nama_daun LIKE '%$search%'"); 
                                            while ($d = mysqli_fetch_array($q)) {
                                                $dna = new dna;
                                                $spesies = $dna->spesies($d['2']);
                                                $ujungdaun = $dna->ujungdaun($d['3']);
                                                $tepidaun = $dna->tepidaun($d['4']);
                                                $permukaandaun = $dna->permukaandaun($d['9']);
                                                $dudukandaun = $dna->dudukandaun($d['10']);
                                                $pangkaldaun = $dna->pangkaldaun($d['11']);
                                                $bentukdaun = $dna->bentukdaun($d['12']);
                                                $tulangdaun = $dna->tulangdaun($d['13']);
                                                // Data DNA
                                                $dna_content = $d['16'];
                                                // Potong DNA jika lebih dari 10 karakter
                                                $shortened_dna = (strlen($dna_content) > 10) ? substr($dna_content, 0, 10) . "..." : $dna_content;
                                                $full_dna = $dna_content;
                                                
                                                echo "<tr>
                                                        <td>$nomor</td>
                                                        <td>$d[1]</td>
                                                        <td>$spesies</td>
                                                        <td>$ujungdaun</td>
                                                        <td>$tepidaun</td>
                                                        <td>$d[5]</td>
                                                        <td>$d[6]</td>
                                                        <td>$d[7]</td>
                                                        <td>$d[8]</td>
                                                        <td>$permukaandaun</td>
                                                        <td>$dudukandaun</td>
                                                        <td>$pangkaldaun</td>
                                                        <td>$bentukdaun</td>
                                                        <td>$tulangdaun</td>
                                                        <td>$d[14]</td>
                                                        <td>$d[15]</td>
                                                        <td class='content'>
                                                            $shortened_dna
                                                            <span class='more-content' style='display: none;'>$full_dna</span>
                                                            <br>
                                                            <span class='show-more'>Show More</span>
                                                        </td>
                                                        <td><img src='../foto/$d[17]' width=100></td>
                                                        <td>
                                                            <button type='button' class='btn btn-success btn-sm' data-pk='$d[0]'>Edit</button>
                                                            <button type='button' class='btn btn-danger btn-sm' data-pk='$d[0]' data-toggle='modal' data-target='#myModal'>Hapus</button>
                                                        </td>
                                                    </tr>";
                                                $nomor++;
                                            }}
                                        ?>


                            </tbody>
                        </table>
                        </div>
                        <div class="row">
                            <!-- NAVIGASI -->
                            <ul class="pagination">
                                <?php if($halamanAktif > 1) : ?>
                                    <li class="page-item"><a class="page-link" href="?halaman=data&page=<?= $halamanAktif - 1; ?>">«</a></li>
                                <?php endif; ?>
                                
                                <?php
                                    // Hitung halaman awal dan akhir yang akan ditampilkan
                                    $mulai = max(1, $halamanAktif - 2);
                                    $akhir = min($mulai + 4, $jumlahHalaman);
                                    
                                    // Loop untuk menampilkan 5 halaman terakhir
                                    for ($i = $mulai; $i <= $akhir; $i++) :
                                ?>
                                    <li class="page-item <?php echo ($i == $halamanAktif) ? 'active' : ''; ?>">
                                        <a class="page-link" href="index.php?halaman=data&page=<?= $i; ?>"><?= $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($halamanAktif < $jumlahHalaman) : ?>
                                    <li class="page-item"><a class="page-link" href="?halaman=data&page=<?= $halamanAktif + 1; ?>">»</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>

                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <!-- /. ROW  -->
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#coba .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href ="index.php?halaman=editdata&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk);
            });
            $(document).on('click', '#coba .btn-danger', function(e) {
                var pk = $(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data tanaman Kalimantan username " + pk + "?");
                $(".modal-footer button:nth-child(1)").off().click(function(e) {
                    window.location.href = "index.php?halaman=data&p=hapus&pk=" + pk;
                });
                console.log("klik tombol hapus dg pk: " + pk);
            });
            $("#input .btn-info").click(function(e){
                window.location.href ="index.php?halaman=input"
            });
        });
    </script>
    
    
    <script>
        $(document).ready(function() {
            // Event handler untuk tombol "Show More"
            $(document).on('click', '.show-more', function() {
                var fullText = $(this).siblings('.more-content').text();
                var namaDaun = $(this).closest('tr').find('td:eq(1)').text(); // Mengambil nama_daun dari tabel
                $('#dnaContent').text(fullText); // Menyisipkan konten DNA lengkap ke dalam modal
                $('#dnaModal').find('.modal-title').text("DNA Lengkap - " + namaDaun); // Menyesuaikan judul modal dengan nama_daun
                $('#dnaModal').modal('show'); // Menampilkan modal
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div> 
    <!-- Modal DNA -->
    <div class="modal fade" id="dnaModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">DNA Lengkap</h4>   
                </div>
                <div class="modal-body" id="dnaContent">
                    <!-- Konten DNA akan dimasukkan di sini -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info btn-sm"  data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    

<?php
    }
    function input() {
?>
    <center><h2>INPUT DATA</h2></center>
    <?php
        global $link;
        $id = '';
        $v = '';
        $y = '';
        $z = '';
        $nama_daun = '';
        $id_spesies = '';
        $id_ujungdaun = '';
        $id_tepidaun = '';
        $warna_tua = '';
        $warna_muda = '';
        $ukuran_panjang = '';
        $ukuran_lebar = '';
        $id_permukaan = '';
        $id_dudukan = '';
        $id_pangkal = '';
        $id_bentuk = '';
        $id_tulang = '';
        $foto = '';
        $val = 'save';
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
               
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                if (!empty($foto)) {
                    // tentukan ukuran width yang diharapkan
                    $width_size = 360;
                    
                    // tentukan di mana image akan ditempatkan setelah diupload
                    $filesave = $folder . $foto;
                    move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                    
                    // menentukan nama image setelah dibuat
                    //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                    
                    // mendapatkan ukuran width dan height dari image
                    list( $width, $height ) = getimagesize($filesave);
                    
                    // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                    $k = $width / $width_size;
                    
                    // menentukan width yang baru
                    $newwidth = $width / $k;
                    
                    // menentukan height yang baru
                    $newheight = $height / $k;
                    
                    // fungsi untuk membuat image yang baru
                    $thumb = imagecreatetruecolor($newwidth, $newheight);
                    $source = imagecreatefromjpeg($filesave);
                    
                    // men-resize image yang baru
                    imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                    
                    // menyimpan image yang baru
                    imagejpeg($thumb, $filesave);
                    
                    imagedestroy($thumb);
                    imagedestroy($source);
                } else {
                    // Jika tidak ada file foto yang diupload, set nilai foto menjadi string kosong
                    $foto = '';
                }
                
                // Proses pengelolaan file DNA
            if (!empty($_FILES['dna']['name'])) {
                $nama = $_FILES['dna']['name'];
                $lokasi = $_FILES['dna']['tmp_name'];
                move_uploaded_file($lokasi, "../dna/".$nama);
                $kk = fopen("../dna/".$nama,"r");
                $baca = fread($kk, filesize("../dna/".$nama));
                $baca2 = preg_replace('/\s+/','',$baca);
                $e = explode("ab1", $baca2);
                $f = 'ab1';
                $c = count($e);
                $v = ltrim($e[0], '>');
                for($i=0; $i<$c; $i++) {
                    $d = "$e[$i]";
                }
                $x = '/([^0-9]+)/';
                $w = '/([^A-Z]+)/';
                $y = preg_replace($x, ' ', $d);
                $z = preg_replace($w, ' ', $d);
                fclose($kk);
            } else {
                $nama = '';
                $f = 'ab1'; 
            }

            // Ambil nilai dari form
            $nama_daun = $_POST['nama_daun'];
            $id_spesies = $_POST['id_spesies'];
            $id_ujungdaun = $_POST['id_ujungdaun'];
            $id_tepidaun = $_POST['id_tepidaun'];
            $warna_tua = $_POST['warna_tua'];
            $warna_muda = $_POST['warna_muda'];
            $ukuran_panjang = $_POST['ukuran_panjang'];
            $ukuran_lebar = $_POST['ukuran_lebar'];
            $id_permukaan = $_POST['id_permukaan'];
            $id_dudukan = $_POST['id_dudukan'];
            $id_pangkal = $_POST['id_pangkal'];
            $id_bentuk = $_POST['id_bentuk'];
            $id_tulang = $_POST['id_tulang'];

            // Masukkan data ke database
            mysqli_query($link, "INSERT INTO data
            (nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto) VALUES 
            ('$nama_daun','$id_spesies','$id_ujungdaun','$id_tepidaun','$warna_tua','$warna_muda','$ukuran_panjang','$ukuran_lebar','$id_permukaan','$id_dudukan','$id_pangkal','$id_bentuk','$id_tulang','$v$f','$y','$z','$foto')");

            // Cek apakah data berhasil dimasukkan
            if(mysqli_affected_rows($link) > 0) {
                echo "
                <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                </div>";
                // Kosongkan nilai variabel
                $nama_daun = ''; $id_spesies = ''; $id_ujungdaun = ''; $id_tepidaun = ''; $warna_tua = ''; $warna_muda = ''; $ukuran_panjang = ''; $ukuran_lebar = ''; 
                $id_permukaan = ''; $id_dudukan = ''; $id_pangkal = ''; $id_bentuk = ''; $id_tulang = ''; $nama = ''; $y = ''; $z = ''; $foto = '';
                $val = 'save';
            } else {
                echo "<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                </div>";
            }
        }
    }
        
    ?>
    <form method="post" enctype="multipart/form-data" role="form" id="input">
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Dagang</label>
                        <input type="text" class="form-control" name="nama_daun" placeholder="Nama Dagang" required="required" value="<?php echo $nama_daun?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Spesies</label>
                        <select class="form-control" name="id_spesies" value="<?php echo $id_spesies?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "SELECT * FROM spesies";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_spesies]>$data[nama_spesies]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Bentuk Ujung Daun</label>
                        <select class="form-control" name="id_ujungdaun" value="<?php echo $id_ujungdaun?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "SELECT * FROM ujungdaun";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_ujungdaun]>$data[bentuk_ujungdaun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Tepi Daun</label>
                        <select class="form-control" name="id_tepidaun" value="<?php echo $id_tepidaun?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "SELECT * FROM tepidaun";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_tepidaun]>$data[tepi_daun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Warna Daun</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="warna_tua" placeholder="Warna Tua" value="<?php echo $warna_tua?>">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="warna_muda" placeholder="Warna Muda" value="<?php echo $warna_muda?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Ukuran Daun</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="ukuran_panjang" placeholder="Ukuran Panjang" value="<?php echo $ukuran_panjang?>">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="ukuran_lebar" placeholder="Ukuran Lebar" value="<?php echo $ukuran_lebar?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama">Permukaan Daun</label>
                        <select class="form-control" name="id_permukaan" value="<?php echo $id_permukaan?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "SELECT * FROM permukaan";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_permukaan]>$data[permukaan_daun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama">Dudukan Daun</label>
                        <select class="form-control" name="id_dudukan" value="<?php echo $id_dudukan?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "select * from dudukan";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_dudukan]>$data[dudukan_daun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama">Pangkal Daun</label>
                        <select class="form-control" name="id_pangkal" value="<?php echo $id_pangkal?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "select * from pangkal";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_pangkal]>$data[pangkal_daun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Bentuk Daun</label>
                        <select class="form-control" name="id_bentuk" value="<?php echo $id_bentuk?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $hasil = mysqli_query($link, "SELECT * FROM bentuk");
                                while($row=mysqli_fetch_array($hasil)){
                                    echo "<option value=$row[id_bentuk]>$row[bentuk_daun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Tulang Daun</label>
                        <select class="form-control" name="id_tulang" value="<?php echo $id_tulang?>">
                            <option>--- PILIH OPSI ---</option>
                            <?php 
                                global $link;
                                $query = "select * from tulang";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    echo "<option value=$data[id_tulang]>$data[tulang_daun]</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">DNA</label>
                        <input type="file" class="form-control-file" name="dna" placeholder="Nama Daun" value="<?php echo $nama?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Tanaman</label>
                        <input type="file" class="form-control-file" name="foto" placeholder="Nama Daun" value="<?php echo $foto?>">
                    </div>
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a></a> Save</button>

        </div>
    </form>
    <br>
    <a href="index.php?halaman=data"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#input .btn-primary").click(function(e){
                window.location.href ="index.php?halaman=data"
            });
        });
    </script>

<?php
    }
    function editdata() {
?>
    <center><h2>EDIT DATA</h2></center>
    <br>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='update') {
                $pk=$_GET['pk'];
                
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];

                if ($_FILES['foto']['error'] != 4) { // Error code 4 means no file uploaded
                    // File is uploaded, process it
                    $filesave = $folder . $foto;
        
                    // Rest of the image processing code (resize, etc.)
                } else {
                    // No new file uploaded, use the previously uploaded photo
                    $foto = $_POST['foto_sebelumnya'];
                }

                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $nama = $_FILES['dna']['name'];
                $lokasi = $_FILES['dna']['tmp_name'];

                // Periksa apakah ada file DNA sebelumnya
                if (!empty($_POST['dna_sebelumnya'])) {
                    $nama = $_POST['dna_sebelumnya'];
                    
                }

                // Pindahkan berkas baru ke direktori tujuan
                move_uploaded_file($lokasi, "../dna/" . $nama);

                // Lanjutkan dengan logika pengolahan DNA seperti sebelumnya
                $kk = fopen("../dna/" . $nama, "r");
                $baca=fread($kk,filesize("../dna/".$nama));
                $baca2=preg_replace('/\s+/','',$baca);
                $e=explode("ab1",$baca2);
                $f='ab1';
                $c=count($e);
                //echo "$e[0]";
                $v=ltrim($e[0],'>');
                //echo "$v","$f","&nbsp;";
                for($i=0;$i<$c;$i++) {
                    $d="$e[$i]";
                }
                $x='/([^0-9]+)/';
                $w='/([^A-Z]+)/';
                $y=preg_replace($x,' ',$d);
                $z=preg_replace($w,' ',$d);
                //echo "&nbsp;$y";
                //echo $z;
                fclose($kk);

                
                $nama_daun=$_POST['nama_daun'];
                $id_spesies=$_POST['id_spesies'];
                $id_ujungdaun=$_POST['id_ujungdaun'];
                $id_tepidaun=$_POST['id_tepidaun'];
                $warna_tua=$_POST['warna_tua'];
                $warna_muda=$_POST['warna_muda'];
                $ukuran_panjang=$_POST['ukuran_panjang'];
                $ukuran_lebar=$_POST['ukuran_lebar'];
                $id_permukaan=$_POST['id_permukaan'];
                $id_dudukan=$_POST['id_dudukan'];
                $id_pangkal=$_POST['id_pangkal'];
                $id_bentuk=$_POST['id_bentuk'];
                $id_tulang=$_POST['id_tulang'];

                mysqli_query($link,"UPDATE data SET
                nama_daun='$nama_daun', id_spesies='$id_spesies', id_ujungdaun='$id_ujungdaun', id_tepidaun='$id_tepidaun', warna_tua='$warna_tua', warna_muda='$warna_muda', ukuran_panjang='$ukuran_panjang', ukuran_lebar='$ukuran_lebar', id_permukaan='$id_permukaan', id_dudukan='$id_dudukan', id_pangkal='$id_pangkal', id_bentuk='$id_bentuk', id_tulang='$id_tulang', nama='$v$f', panjang_dna='$y', dna='$z', foto='$foto' WHERE id='$pk'");
                
                if(mysqli_affected_rows($link)>0){
                    echo"<script>window.location.replace('index.php?halaman=data')</script>
                    <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>";
                    $nama_daun=""; 
                    $id_spesies=""; 
                    $id_ujungdaun=""; 
                    $id_tepidaun=""; 
                    $warna_tua=""; 
                    $warna_muda=""; 
                    $ukuran_panjang=""; 
                    $ukuran_lebar=""; 
                    $id_permukaan="";
                    $id_dudukan=""; 
                    $id_pangkal=""; 
                    $id_bentuk=""; 
                    $id_tulang="";
                    $nama=""; 
                    $y=""; 
                    $z=""; 
                    $foto="";
                    $val="save";
                }
            }
        }

        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM data WHERE id='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id='$pk'");
                $d=mysqli_fetch_row($q);
                $nama_daun=$d[1];
                $id_spesies=$d[2];
                $id_ujungdaun=$d[3];
                $id_tepidaun=$d[4];
                $warna_tua=$d[5];
                $warna_muda=$d[6];
                $ukuran_panjang=$d[7];
                $ukuran_lebar=$d[8];
                $id_permukaan=$d[9];
                $id_dudukan=$d[10];
                $id_pangkal=$d[11];
                $id_bentuk=$d[12];
                $id_tulang=$d[13];
                $nama=$d[14];
                $y=$d[15];
                $z=$d[16];
                $foto=$d[17];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($nama_daun)) $nama_daun='';
            if(empty($id_spesies)) $id_spesies='';
            if(empty($id_ujungdaun)) $id_ujungdaun='';
            if(empty($id_tepidaun)) $id_tepidaun='';
            if(empty($warna_tua)) $warna_tua='';
            if(empty($warna_muda)) $warna_muda='';
            if(empty($ukuran_panjang)) $ukuran_panjang='';
            if(empty($ukuran_lebar)) $ukuran_lebar='';
            if(empty($id_permukaan)) $id_permukaan='';
            if(empty($id_dudukan)) $id_dudukan='';
            if(empty($id_pangkal)) $id_pangkal='';
            if(empty($id_bentuk)) $id_bentuk='';
            if(empty($id_tulang)) $id_tulang='';
            if(empty($nama)) $nama='';
            if(empty($y)) $y='';
            if(empty($z)) $z='';
            if(empty($foto)) $foto='';
        }
    ?>
    <div class="panel-heading">
        <div class="alert alert-info"><h4>PERHATIAN..!!! </h4>
        <p>Setiap melakukan EDIT DATA, dimohon untuk mengisi seluruh data (terutama data opsi seperti Nama Spesies, Bentuk Ujung Daun, Tepi Daun, Permukaan Daun, Dudukan Daun, Pangkal Daun, Bentuk Daun dan Tulang Daun. Serta file DNA dan Foto Tanaman. Agar ketika update data, data-data tersebut tidak kosong. Terima Kasih) </p></div>
    </div>
    <form method="post" enctype="multipart/form-data" role="form" id="input">
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Daun</label>
                        <input type="text" class="form-control" name="nama_daun" placeholder="Nama Daun" required="required" value="<?php echo $nama_daun?>">
                    </div>
                    
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Spesies</label>
                        <select class="form-control" name="id_spesies">
                            <?php 
                                global $link;
                                $query = "SELECT * FROM spesies";
                                $hasil = mysqli_query($link, $query);
                                
                                while ($data = mysqli_fetch_array($hasil)) {
                                    $selected = ($data['id_spesies'] == $id_spesies) ? 'selected' : '';
                                    echo "<option value={$data['id_spesies']} $selected>{$data['nama_spesies']}</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Bentuk Ujung Daun</label>
                        <select class="form-control" name="id_ujungdaun">
                            
                            <?php 
                                global $link;
                                $query = "SELECT * FROM ujungdaun";
                                $hasil = mysqli_query($link,$query);

                                while($data=mysqli_fetch_array($hasil)){
                                    $selected = ($data['id_ujungdaun'] == $id_ujungdaun) ? 'selected' : '';
                                    echo "<option value={$data['id_ujungdaun']} $selected>{$data['bentuk_ujungdaun']}</option>";
                                   
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Tepi Daun</label>
                        <select class="form-control" name="id_tepidaun">
                            
                            <?php 
                                global $link;
                                $query = "SELECT * FROM tepidaun";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    $selected = ($data['id_tepidaun'] == $id_tepidaun) ? 'selected' : '';
                                    echo "<option value={$data['id_tepidaun']} $selected>{$data['tepi_daun']}</option>";
                                    
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Warna Daun</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="warna_tua" placeholder="Warna Tua"  value="<?php echo $warna_tua?>">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="warna_muda" placeholder="Warna Muda"  value="<?php echo $warna_muda?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Ukuran Daun</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="ukuran_panjang" placeholder="Ukuran Panjang"  value="<?php echo $ukuran_panjang?>">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="ukuran_lebar" placeholder="Ukuran Lebar"  value="<?php echo $ukuran_lebar?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama">Permukaan Daun</label>
                        <select class="form-control" name="id_permukaan">
                            
                            <?php 
                                global $link;
                                $query = "SELECT * FROM permukaan";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    $selected = ($data['id_permukaan'] == $id_permukaan) ? 'selected' : '';
                                    echo "<option value={$data['id_permukaan']} $selected>{$data['permukaan_daun']}</option>";
                                    
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama">Dudukan Daun</label>
                        <select class="form-control" name="id_dudukan">
                            
                            <?php 
                                global $link;
                                $query = "SELECT * from dudukan";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    $selected = ($data['id_dudukan'] == $id_dudukan) ? 'selected' : '';
                                    echo "<option value={$data['id_dudukan']} $selected>{$data['dudukan_daun']}</option>";
                                  
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama">Pangkal Daun</label>
                        <select class="form-control" name="id_pangkal">
                            
                            <?php 
                                global $link;
                                $query = "SELECT * from pangkal";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    $selected = ($data['id_pangkal'] == $id_pangkal) ? 'selected' : '';
                                    echo "<option value={$data['id_pangkal']} $selected>{$data['pangkal_daun']}</option>";
                                    
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Bentuk Daun</label>
                        <select class="form-control" name="id_bentuk" value="<?php echo $id_bentuk?>">
                            
                            <?php 
                                global $link;
                                $hasil = mysqli_query($link, "SELECT * FROM bentuk");
                                while($row=mysqli_fetch_array($hasil)){
                                    $selected = ($row['id_bentuk'] == $id_bentuk) ? 'selected' : '';
                                    echo "<option value={$row['id_bentuk']} $selected>{$row['bentuk_daun']}</option>";
                                    
                                }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Tulang Daun</label>
                        <select class="form-control" name="id_tulang" value="<?php echo $id_tulang?>">
                            
                            <?php 
                                global $link;
                                $query = "select * from tulang";
                                $hasil = mysqli_query($link,$query);
                                while($data=mysqli_fetch_array($hasil)){
                                    $selected = ($data['id_tulang'] == $id_tulang) ? 'selected' : '';
                                    echo "<option value={$data['id_tulang']} $selected>{$data['tulang_daun']}</option>";
                                    
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">DNA</label>
                        <input type="file" class="form-control-file" name="dna">
                        <?php if (!empty($nama)) : ?>
                            <p>File DNA sebelumnya: <?php echo "<a href=\"../dna/$nama\" target=_blank>$nama</a>";?></p>
                            <input type="hidden" name="dna_sebelumnya" value="<?php echo $nama; ?>">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Tanaman</label>
                        <input type="file" class="form-control-file" name="foto" value="<?php echo $foto?>">
                        <?php if (!empty($foto)) : ?>
                            <p>File foto sebelumnya: <?php echo "<a href=\"../dna/$foto\" target=_blank>$foto</a>";?></p>
                            <input type="hidden" name="foto_sebelumnya" value="<?php echo $foto; ?>">
                        <?php endif; ?>
                       
                    </div>
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a></a>Update</button>

        </div>
    </form>
    <br>
    <a href="index.php?halaman=data"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#input .btn-primary").click(function(e){
                window.location.href ="index.php?halaman=data"
            });
        });
    </script>

<?php
    }
    function datasulawesi() { 
?>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        .pagination {
        display: flex;
        justify-content: right;
        list-style: none;
        padding-right: 30px;
        margin-top: 0px;
        margin-bottom: 20px;
        }
        .pagination li {
            margin: 0 5px;
        }
        .pagination a {
            padding: 5px 10px;
            text-decoration: none;
            color: #428bca;
            border: 1px solid #428bca;
            border-radius: 3px;
        }
        .pagination a.active,
        .pagination a:hover {
            background-color: #428bca;
            color: #fff;
            border-color: #428bca;
        }

    </style>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
                $folder = "../foto/";
                $foto_sulawesi = $_FILES['foto_sulawesi']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto_sulawesi;
                move_uploaded_file($_FILES['foto_sulawesi']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);

                $id_sulawesi=$_POST['id_sulawesi'];
                $no_kol=$_POST['no_kol'];
                $jenis=$_POST['jenis'];
                $suku=$_POST['suku'];
                //echo $no_kol." ".$jenis." ".$suku;
                
                mysqli_query($link,"INSERT INTO data_sulawesi
                (id_sulawesi,no_kol,jenis,suku,foto_sulawesi) VALUES 
                ('$id_sulawesi','$no_kol','$jenis','$suku','$foto_sulawesi')");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong>Data Berhasil Masuk
                    </div>";
                   
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong>Data Gagal Masuk
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];

                $folder = "../foto/";
                $foto_sulawesi = $_FILES['foto_sulawesi']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto_sulawesi;
                move_uploaded_file($_FILES['foto_sulawesi']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_sulawesi=$_POST['id_sulawesi'];
                $no_kol=$_POST['no_kol'];
                $jenis=$_POST['jenis'];
                $suku=$_POST['suku'];
                
                mysqli_query($link,"UPDATE data_sulawesi SET
                no_kol='$no_kol', jenis='$jenis', suku='$suku', foto_sulawesi='$foto_sulawesi' WHERE id_sulawesi='$pk'");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> berhasil diubah....
                    </div>";
                    $no_kol=''; $jenis=''; $suku=''; $foto_sulawesi=''; 
                    $val='save';
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> tidak ada perubahan....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM data_sulawesi WHERE id_sulawesi='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi WHERE id_sulawesi='$pk'");
                $d=mysqli_fetch_row($q);
                $no_kol=$d[1];
                $jenis=$d[2];
                $suku=$d[3];
                $foto_sulawesi=$d[4];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($no_kol)) $no_kol='';
            if(empty($jenis)) $jenis='';
            if(empty($suku)) $suku='';
            if(empty($foto_sulawesi)) $foto_sulawesi='';
        }
    ?>
    <div class="row">
        <div class="col-md-12" id="input_sul">
            <h2>Data Tanaman Sulawesi</h2>
            <h5>KARAKTERISASI DAN ANATOMI TANAMAN SULAWESI UNTUK AQUASPACE</h5>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <button class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH DATA</button>
                <?php
                    require_once __DIR__ . '/visibility_helper.php';
                    admin_handle_visibility_toggle($link, 'sulawesi', 'datasulawesi');
                    admin_render_visibility_button($link, 'sulawesi', 'datasulawesi');
                ?>
                <a href="../../#jelajahi" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <!-- /. ROW  -->
    <hr />
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Data Tanaman Sulawesi
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="coba_sul">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Koleksi</th>
                                    <th>Jenis</th>
                                    <th>Suku</th>
                                    <th>Foto Tanaman</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $jumlahDataPerHalaman=10;
                                    $result=mysqli_query($link,"SELECT * FROM data_sulawesi");
                                    $jumlahData=mysqli_num_rows($result);
                                    $jumlahHalaman=ceil($jumlahData/$jumlahDataPerHalaman);
                                    $halamanAktif=(isset($_GET["page"])) ? $_GET["page"] : 1;
                                    //halamanAktif = 2, awalData = 10
                                    //halamanAktif = 3, awalData = 20
                                    $awalData=($jumlahDataPerHalaman*$halamanAktif)-$jumlahDataPerHalaman;
                                    //var_dump($halamanAktif);

                                    global $link;
                                    $nomor= $awalData + 1;
                                    if(!ISSET($_POST['cari'])) {
                                    $q=mysqli_query($link,"SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi 
                                                    FROM data_sulawesi ORDER BY id_sulawesi ASC LIMIT $awalData, $jumlahDataPerHalaman"); 
                                    while($d=mysqli_fetch_array($q)) {
                                        echo"<tr>
                                            <td>$nomor</td>
                                            <td>$d[1]</td>
                                            <td>$d[2]</td>
                                            <td>$d[3]</td>
                                            <td><img src='../foto/$d[4]' width=100></td>
                                            <td>
                                                <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                            </td>
                                        </tr>";
                                        $nomor++;
                                    }}?>
                                    <?php
                                        if(ISSET($_POST['cari'])) {
                                            $search=$_POST['search'];
                                            $q=mysqli_query($link,"SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi
                                            FROM data_sulawesi WHERE jenis LIKE '%$search%' 
                                            "); 
                                            while($d=mysqli_fetch_array($q)) {
                                                echo"<tr>
                                                <td>$d[0]</td>
                                                <td>$d[1]</td>
                                                <td>$d[2]</td>
                                                <td>$d[3]</td>
                                                <td><img src='../foto/$d[4]' width=100 height=100></td>
                                                <td>
                                                    <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                    <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                                </td>
                                            </tr>";
                                            $nomor++;
                                        }}
                                    ?>

                            </tbody>
                        </table>
                        </div>
                    
                </div>
                <div class="row">
                    <!-- NAVIGASI -->
                    <ul class="pagination">
                        <?php if($halamanAktif > 1) : ?>
                            <li class="page-item"><a class="page-link" href="?halaman=datasulawesi&page=<?= $halamanAktif - 1; ?>">«</a></li>
                        <?php endif; ?>
                        
                        <?php
                            // Hitung halaman awal dan akhir yang akan ditampilkan
                            $mulai = max(1, $halamanAktif - 2);
                            $akhir = min($mulai + 4, $jumlahHalaman);
                            
                            // Loop untuk menampilkan 5 halaman terakhir
                            for ($i = $mulai; $i <= $akhir; $i++) :
                        ?>
                            <li class="page-item <?php echo ($i == $halamanAktif) ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?halaman=datasulawesi&page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datasulawesi&page=<?= $halamanAktif + 1; ?>">»</a></li>
                        <?php endif; ?>
                    </ul>
                </div>        
                                
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <!-- /. ROW  -->
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#coba_sul .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href ="index.php?halaman=editdatasulawesi&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk);
            });
            
            $("#coba_sul .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data tanaman Sulawesi username "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href ="index.php?halaman=datasulawesi&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk);
            });
            $("#input_sul .btn-info").click(function(e){
                window.location.href ="index.php?halaman=input_sulawesi"
            });
        });
    </script>
    
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4> 
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
<?php
    }
    function input_sulawesi() {
?>
    <center><h2>INPUT DATA</h2></center>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
                
                $folder = "../foto/";
                $foto_sulawesi = $_FILES['foto_sulawesi']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto_sulawesi;
                move_uploaded_file($_FILES['foto_sulawesi']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_sulawesi=$_POST['id_sulawesi'];
                $no_kol=$_POST['no_kol'];
                $jenis=$_POST['jenis'];
                $suku=$_POST['suku'];
                //echo $no_kol." ".$jenis." ".$suku;
                
                mysqli_query($link,"INSERT INTO data_sulawesi
                (id_sulawesi,no_kol,jenis,suku,foto_sulawesi) VALUES 
                ('$id_sulawesi','$no_kol','$jenis','$suku','$foto_sulawesi')");
                
                                
                if(mysqli_affected_rows($link)>0) { 
                    echo " <script>window.location.replace('index.php?halaman=datasulawesi')</script>
                    <div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data berhasil input....
                    </div>";
                    $no_kol=''; $jenis=''; $suku=''; 
                    $val='save';
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> Data gagal input....
                    </div>";
                }
            }
        }
        else {
            $val='save';
            if(empty($no_kol)) $no_kol='';
            if(empty($jenis)) $jenis='';
            if(empty($suku)) $suku='';
            if(empty($foto_sulawesi)) $foto_sulawesi='';
        }
    ?>
    <form method="post" enctype="multipart/form-data" role="form" id="input_sul">
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">No. Koleksi</label>
                        <input type="text" class="form-control" name="no_kol" placeholder="No Koleksi" required="required" value="<?php echo $no_kol?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Jenis</label>
                        <input type="text" class="form-control" name="jenis" placeholder="Jenis" required="required" value="<?php echo $jenis?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Suku</label>
                        <input type="text" class="form-control" name="suku" placeholder="Suku"  value="<?php echo $suku?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Tanaman</label>
                        <input type="file" class="form-control-file" name="foto_sulawesi" placeholder="Nama Daun" value="<?php echo $foto_sulawesi?>">
                    </div>
                </div>
            </div>
            
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a></a> Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datasulawesi"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#input_sul .btn-primary").click(function(e){
                window.location.href ="index.php?halaman=datasulawesi"
            });
        });
    </script>

<?php
    }
    function editdatasulawesi() {
?>
    <center><h2>EDIT DATA</h2></center>
    <br>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='update') {
                $pk=$_GET['pk'];
                
                $folder = "../foto/";
                $foto_sulawesi = $_FILES['foto_sulawesi']['name'];

                if ($_FILES['foto_sulawesi']['error'] != 4) { // Error code 4 means no file uploaded
                    // File is uploaded, process it
                    $filesave = $folder . $foto_sulawesi;
        
                    // Rest of the image processing code (resize, etc.)
                } else {
                    // No new file uploaded, use the previously uploaded photo
                    $foto_sulawesi = $_POST['foto_sebelumnya'];
                }

                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto_sulawesi;
                move_uploaded_file($_FILES['foto_sulawesi']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);

                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);

                
                $no_kol=$_POST['no_kol'];
                $jenis=$_POST['jenis'];
                $suku=$_POST['suku'];
                

                mysqli_query($link,"UPDATE data_sulawesi SET
                no_kol='$no_kol', jenis='$jenis', suku='$suku', foto_sulawesi='$foto_sulawesi' WHERE id_sulawesi='$pk'");
                
                if(mysqli_affected_rows($link)>0){
                    echo" <script>window.location.replace('index.php?halaman=datasulawesi')</script>
                    <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    
                   
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>"; 
                    $no_kol=""; 
                    $jenis=""; 
                    $suku=""; 
                    $foto_sulawesi="";
                    $val="save";
                }
                
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM data_sulawesi WHERE id_sulawesi='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi WHERE id_sulawesi='$pk'");
                $d=mysqli_fetch_row($q);
                $no_kol=$d[1];
                $jenis=$d[2];
                $suku=$d[3];
                $foto_sulawesi=$d[4];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($no_kol)) $no_kol='';
            if(empty($jenis)) $jenis='';
            if(empty($suku)) $suku='';
            if(empty($foto_sulawesi)) $foto_sulawesi='';
        }
    ?>
    <div class="panel-heading">
        <div class="alert alert-info"><h4>PERHATIAN..!!! </h4>
        <p>Setiap melakukan EDIT DATA, dimohon untuk mengisi seluruh data. Agar ketika update data, data-data tersebut tidak kosong. Terima Kasih </p></div>
    </div>
    <form method="post" enctype="multipart/form-data" role="form" id="input_sul">
    <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">No. Koleksi</label>
                        <input type="text" class="form-control" name="no_kol" placeholder="No Koleksi" required="required" value="<?php echo $no_kol?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Jenis</label>
                        <input type="text" class="form-control" name="jenis" placeholder="Jenis" required="required" value="<?php echo $jenis?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Suku</label>
                        <input type="text" class="form-control" name="suku" placeholder="Suku"  value="<?php echo $suku?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Tanaman</label>
                        <input type="file" class="form-control-file" name="foto_sulawesi" placeholder="Nama Daun" value="<?php echo $foto_sulawesi?>">
                    </div>
                    <?php if (!empty($foto_sulawesi)) : ?>
                            <input type="hidden" name="foto_sebelumnya" value="<?php echo $foto_sulawesi; ?>">
                            <p>File foto sebelumnya: <?php echo "<a href=\"../$foto_sulawesi\" target=_blank>$foto_sulawesi</a>";?></p>
                        <?php endif; ?>
                </div>
            </div>
            
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a></a> Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datasulawesi"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#input_sul .btn-primary").click(function(e){
                window.location.href ="index.php?halaman=datasulawesi"
            });
        });
    </script>

<?php
    }
    function datadunia() { 
?>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        .pagination {
        display: flex;
        justify-content: right;
        list-style: none;
        padding-right: 30px;
        margin-top: 0px;
        margin-bottom: 20px;
        }
        .pagination li {
            margin: 0 5px;
        }
        .pagination a {
            padding: 5px 10px;
            text-decoration: none;
            color: #428bca;
            border: 1px solid #428bca;
            border-radius: 3px;
        }
        .pagination a.active,
        .pagination a:hover {
            background-color: #428bca;
            color: #fff;
            border-color: #428bca;
        }
    </style>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {

                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_dunia=$_POST['id_dunia'];
                $commoname=$_POST['commoname'];                
                $kingdom=$_POST['kingdom'];
                $ordo=$_POST['ordo'];
                $family=$_POST['family'];
                $genus=$_POST['genus'];
                $species=$_POST['species'];

                mysqli_query($link,"INSERT INTO dunia
                (id_dunia,commoname,kingdom,ordo,family,genus,species,foto) VALUES 
                ('$id_dunia','$commoname','$kingdom','$ordo','$family','$genus','$species','$foto')");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong>Data Berhasil Masuk !!!
                    </div>";
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong>Data Gagal Masuk !!!
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];

                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_dunia=$_POST['id_dunia'];
                $commoname=$_POST['commoname'];                
                $kingdom=$_POST['kingdom'];
                $ordo=$_POST['ordo'];
                $family=$_POST['family'];
                $genus=$_POST['genus'];
                $species=$_POST['species'];

                mysqli_query($link,"UPDATE dunia SET
                kingdom='$kingdom',commoname='$commoname' , ordo='$ordo', family='$family', genus='$genus', species='$species', foto='$foto' WHERE id_dunia='$pk'");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $commoname=''; $kingdom=''; $ordo=''; $family=''; $genus=''; $species=''; $foto='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM dunia WHERE id_dunia='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia WHERE id_dunia='$pk'");
                $d=mysqli_fetch_row($q);
                $commoname=$d[1];
                $kingdom=$d[2];
                $ordo=$d[3];
                $family=$d[4];
                $genus=$d[5];
                $species=$d[6];
                $foto=$d[7];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($commoname)) $commoname='';
            if(empty($kingdom)) $kingdom='';
            if(empty($ordo)) $ordo='';
            if(empty($family)) $family='';
            if(empty($genus)) $genus='';
            if(empty($species)) $species='';
            if(empty($foto)) $foto='';
        }
    ?>
    <div class="row">
        <div class="col-md-12" id="input">
            <h2>Data Tanaman Dunia</h2>
            <h5>KARAKTERISASI DAN ANATOMI TANAMAN DUNIA UNTUK AQUASPACE</h5>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <button class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH DATA</button>
                <?php
                    require_once __DIR__ . '/visibility_helper.php';
                    admin_handle_visibility_toggle($link, 'dunia', 'datadunia');
                    admin_render_visibility_button($link, 'dunia', 'datadunia');
                ?>
                <a href="../../#jelajahi" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <!-- /. ROW  -->
    <hr />
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Data Tanaman
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="coba">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Common Name</th>
                                    <th>Kingdom</th>
                                    <th>Order</th>
                                    <th>Family</th>
                                    <th>Genus</th>
                                    <th>Species</th>
                                    <th>Foto</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                    $jumlahDataPerHalaman=10;
                                    $result=mysqli_query($link,"SELECT * FROM dunia");
                                    $jumlahData=mysqli_num_rows($result);
                                    $jumlahHalaman=ceil($jumlahData/$jumlahDataPerHalaman);
                                    $halamanAktif=(isset($_GET["page"])) ? $_GET["page"] : 1;
                                    //halamanAktif = 2, awalData = 10
                                    //halamanAktif = 3, awalData = 20
                                    $awalData=($jumlahDataPerHalaman*$halamanAktif)-$jumlahDataPerHalaman;
                                    //var_dump($halamanAktif);

                                    global $link;
                                    $nomor= $awalData + 1;
                                    if(!ISSET($_POST['cari'])) {
                                        $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia ORDER BY commoname ASC LIMIT $awalData, $jumlahDataPerHalaman"); 
                                        while($d=mysqli_fetch_array($q)) {
                                            echo"<tr>
                                                <td>$nomor</td>
                                                <td>$d[1]</td>
                                                <td>$d[2]</td>
                                                <td>$d[3]</td>
                                                <td>$d[4]</td>
                                                <td>$d[5]</td>
                                                <td>$d[6]</td>
                                                <td>
                                                    <img src='../foto/$d[7]' width=100>
                                                </td>
                                                <td>
                                                    <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                    <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                                </td>
                                            </tr>";
                                            $nomor++;
                                        }
                                    }
                                ?>
                                <?php
                                    if(ISSET($_POST['cari'])) {
                                        $search=$_POST['search'];
                                        $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia WHERE commoname LIKE '%$search%'"); 
                                        while($d=mysqli_fetch_array($q)) {
                                            echo"<tr>
                                                <td>$nomor</td>
                                                <td>$d[1]</td>
                                                <td>$d[2]</td>
                                                <td>$d[3]</td>
                                                <td>$d[4]</td>
                                                <td>$d[5]</td>
                                                <td>$d[6]</td>
                                                <td>
                                                    <img src='../foto/$d[7]' width=100>
                                                </td>
                                                <td>
                                                    <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                    <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                                </td>
                                            </tr>";
                                        $nomor++;
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                        </div>
                    
                </div>
                <div class="row">
                    <!-- NAVIGASI -->
                    <ul class="pagination">
                        <?php if($halamanAktif > 1) : ?>
                            <li class="page-item"><a class="page-link" href="?halaman=datadunia&page=<?= $halamanAktif - 1; ?>">«</a></li>
                        <?php endif; ?>
                        
                        <?php
                            // Hitung halaman awal dan akhir yang akan ditampilkan
                            $mulai = max(1, $halamanAktif - 2);
                            $akhir = min($mulai + 4, $jumlahHalaman);
                            
                            // Loop untuk menampilkan 5 halaman terakhir
                            for ($i = $mulai; $i <= $akhir; $i++) :
                        ?>
                            <li class="page-item <?php echo ($i == $halamanAktif) ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?halaman=datadunia&page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datadunia&page=<?= $halamanAktif + 1; ?>">»</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <!-- /. ROW  -->
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#coba .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href ="index.php?halaman=editdatadunia&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk);
            });
            $("#coba .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data tanaman Dunia nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href ="index.php?halaman=datadunia&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk);
            });
            $("#input .btn-info").click(function(e){
                window.location.href ="index.php?halaman=inputdunia"
            });
        });
    </script>
    
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
    

<?php
    }
    function inputdunia() {
?>
    <div class="panel-heading text-center">
        <h2>INPUT DATA</h2>
    </div>
    
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {

                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_dunia=$_POST['id_dunia'];
                $commoname=$_POST['commoname'];                
                $kingdom=$_POST['kingdom'];
                $ordo=$_POST['ordo'];
                $family=$_POST['family'];
                $genus=$_POST['genus'];
                $species=$_POST['species'];

                mysqli_query($link,"INSERT INTO dunia
                (id_dunia,commoname,kingdom,ordo,family,genus,species,foto) VALUES 
                ('$id_dunia','$commoname','$kingdom','$ordo','$family','$genus','$species','$foto')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<script>window.location.replace('index.php?halaman=datadunia')</script>
                    <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $commoname=''; $kingdom=''; $ordo=''; $family=''; $genus=''; $species=''; $foto='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }
            }
        }
        else {
            $val='save';
            if(empty($commoname)) $commoname='';
            if(empty($kingdom)) $kingdom='';
            if(empty($ordo)) $ordo='';
            if(empty($family)) $family='';
            if(empty($genus)) $genus='';
            if(empty($species)) $species='';
            if(empty($foto)) $foto='';
        }
    ?>
    <form method="post" enctype="multipart/form-data" role="form" id="input">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nama">Common Name</label>
                        <input type="text" class="form-control" name="commoname" placeholder="Common Name" required="required" value="<?php echo $commoname?>">
                    </div>
                </div> 
            </div>             
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Kingdom</label>
                        <input type="text" class="form-control" name="kingdom" placeholder="Kingdom"  value="<?php echo $kingdom?>">                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Order</label>
                        <input type="text" class="form-control" name="ordo" placeholder="Order"  value="<?php echo $ordo?>">                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Family</label>
                        <input type="text" class="form-control" name="family" placeholder="Family"  value="<?php echo $family?>">                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Genus</label>
                        <input type="text" class="form-control" name="genus" placeholder="Genus"  value="<?php echo $genus?>">                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Species</label>
                        <input type="text" class="form-control" name="species" placeholder="Species"  value="<?php echo $species?>">                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Tanaman</label>
                        <input type="file" class="form-control-file" name="foto" value="<?php echo $foto?>">
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a></a> Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datadunia"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#input .btn-primary").click(function(e){
                window.location.href ="index.php?halaman=datadunia"
            });
        });
    </script>

<?php
    }
    function editdatadunia() {
?>
    <center><h2>EDIT DATA</h2></center>
    <br>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='update') {
                $pk=$_GET['pk'];
            
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                if ($_FILES['foto']['error'] != 4) { // Error code 4 means no file uploaded
                    // File is uploaded, process it
                    $filesave = $folder . $foto;
        
                    // Rest of the image processing code (resize, etc.)
                } else {
                    // No new file uploaded, use the previously uploaded photo
                    $foto = $_POST['foto_sebelumnya'];
                }

                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                
                $commoname=$_POST['commoname'];                
                $kingdom=$_POST['kingdom'];
                $ordo=$_POST['ordo'];
                $family=$_POST['family'];
                $genus=$_POST['genus'];
                $species=$_POST['species'];
                

                mysqli_query($link,"UPDATE dunia SET
                kingdom='$kingdom',commoname='$commoname' , ordo='$ordo', family='$family', genus='$genus', species='$species', foto='$foto' WHERE id_dunia='$pk'");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<script>window.location.replace('index.php?halaman=datadunia')</script>
                    <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                    $commoname=""; 
                    $kingdom=""; 
                    $ordo=""; 
                    $family=""; 
                    $genus=""; 
                    $species=""; 
                    $foto="";
                    $val="save";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM dunia WHERE id_dunia='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia WHERE id_dunia='$pk'");
                $d=mysqli_fetch_row($q);
                $commoname=$d[1];
                $kingdom=$d[2];
                $ordo=$d[3];
                $family=$d[4];
                $genus=$d[5];
                $species=$d[6];
                $foto=$d[7];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($commoname)) $commoname='';
            if(empty($kingdom)) $kingdom='';
            if(empty($ordo)) $ordo='';
            if(empty($family)) $family='';
            if(empty($genus)) $genus='';
            if(empty($species)) $species='';
            if(empty($foto)) $foto='';
        }
    ?>
    <div class="panel-heading">
        <div class="alert alert-info"><h4>PERHATIAN..!!! </h4>
        <p>Setiap melakukan EDIT DATA, dimohon untuk mengisi seluruh data terutama <strong>FOTO TANAMAN.</strong> Agar ketika update data, data-data tersebut tidak kosong. Terima Kasih) </p></div>
    </div>
    <form method="post" enctype="multipart/form-data" role="form" id="input">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nama">Common Name</label>
                        <input type="text" class="form-control" name="commoname" placeholder="Common Name" required="required" value="<?php echo $commoname?>">
                    </div>
                </div>  
            </div>             
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Kingdom</label>
                        <input type="text" class="form-control" name="kingdom" placeholder="Kingdom"  value="<?php echo $kingdom?>">                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Order</label>
                        <input type="text" class="form-control" name="ordo" placeholder="Order"  value="<?php echo $ordo?>">                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Family</label>
                        <input type="text" class="form-control" name="family" placeholder="Family"  value="<?php echo $family?>">                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Genus</label>
                        <input type="text" class="form-control" name="genus" placeholder="Genus"  value="<?php echo $genus?>">                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Species</label>
                        <input type="text" class="form-control" name="species" placeholder="Species"  value="<?php echo $species?>">                        
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Tanaman</label>
                        <input type="file" class="form-control-file" name="foto" value="<?php echo $foto?>">
                        <?php if (!empty($foto)) : ?>
                            <input type="hidden" name="foto_sebelumnya" value="<?php echo $foto; ?>">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a></a> Save</button>
        </div>
    </form>
    
    <br>
    <a href="index.php?halaman=datadunia"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>
    <!-- SCRIPT BUTTON -->


    <?php
    }
    function datasenyawa() { 
?>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        .pagination {
        display: flex;
        justify-content: right;
        list-style: none;
        padding-right: 30px;
        margin-top: 0px;
        margin-bottom: 20px;
        }
        .pagination li {
            margin: 0 5px;
        }
        .pagination a {
            padding: 5px 10px;
            text-decoration: none;
            color: #428bca;
            border: 1px solid #428bca;
            border-radius: 3px;
        }
        .pagination a.active,
        .pagination a:hover {
            background-color: #428bca;
            color: #fff;
            border-color: #428bca;
        }
        /* Modal adjustments for responsiveness */
    .modal-dialog {
        max-width: 100%;
        margin: 1.75rem auto;
    }

    .modal-body {
        overflow-y: auto; /* Allow vertical scrolling */
    }

    .ml-auto {
        margin-left: auto;
        margin-top : 5px;
        margin-right : 15px;
        display: flex;
        align-items: center;
    }

    @media (max-width: 576px) {
        .modal-dialog {
            width: 100%;
            margin: 0;
        }

        .modal-content {
            height: 100vh;
        }

        .modal-body canvas {
            width: 100% !important;
            height: auto !important;
        }
    }

    </style>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {

                $senyawa_folder = "../senyawa/"; // Lokasi folder untuk menyimpan file PDF
                $senyawa = $_FILES['senyawa']['name'];
                $filesave = $senyawa_folder . $senyawa;
                move_uploaded_file($_FILES['senyawa']['tmp_name'], $filesave);

                $id_senyawa=$_POST['id_senyawa'];
                $nama_tanaman=$_POST['nama_tanaman'];                
                $senyawa=$_POST['senyawa'];
                
                mysqli_query($link,"INSERT INTO data_senyawa
                (id_senyawa,nama_tanaman,senyawa) VALUES 
                ('$id_senyawa','$nama_tanaman','$senyawa')");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong>Data Berhasil Masuk
                    </div>";
                   
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong>Data Gagal Masuk
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];

                $senyawa_folder = "../senyawa/"; // Lokasi folder untuk menyimpan file PDF
                $senyawa = $_FILES['senyawa']['name'];
                $filesave = $senyawa_folder . $senyawa;
                move_uploaded_file($_FILES['senyawa']['tmp_name'], $filesave);

                              
                $id_senyawa=$_POST['id_senyawa'];
                $nama_tanaman=$_POST['nama_tanaman'];
                $senyawa=$_POST['senyawa'];
                
                mysqli_query($link,"UPDATE data_senyawa SET
                nama_tanaman='$nama_tanaman', senyawa='$senyawa' WHERE id_senyawa='$pk'");
                
                if(mysqli_affected_rows($link)>0) { 
                    echo "<div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> berhasil diubah....
                    </div>";
                    $nama_tanaman=''; $senyawa=''; 
                    $val='save';
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> tidak ada perubahan....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p = $_GET['p'];
            $pk = (int)($_GET['pk'] ?? 0);
            if($p == 'hapus') {
                $delName = "ID #$pk";
                if ($pk > 0) {
                    $qDel = mysqli_query($link, "SELECT nama_tanaman FROM data_senyawa WHERE id_senyawa='$pk'");
                    if ($qDel && ($rDel = mysqli_fetch_row($qDel)) && !empty($rDel[0])) {
                        $delName = $rDel[0];
                    }
                }
                $delOk = ($pk > 0) ? mysqli_query($link, "DELETE FROM data_senyawa WHERE id_senyawa='$pk'") : false;
                if ($delOk && mysqli_affected_rows($link) > 0) {
                    $_SESSION['senyawa_flash'] = [
                        'type' => 'success',
                        'title' => 'Data Dihapus!',
                        'msg' => 'Data senyawa "' . $delName . '" telah berhasil dihapus.'
                    ];
                } else {
                    $_SESSION['senyawa_flash'] = [
                        'type' => 'danger',
                        'title' => 'Gagal Menghapus!',
                        'msg' => 'Data senyawa gagal dihapus atau sudah tidak tersedia.'
                    ];
                }
                echo "<script>window.location.replace('index.php?halaman=datasenyawa');</script>";
                return;
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT id_senyawa,nama_tanaman,senyawa FROM data_senyawa WHERE id_senyawa='$pk'");
                $d=mysqli_fetch_row($q);
                $nama_tanaman=$d[1];
                $senyawa=$d[2];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($nama_tanaman)) $nama_tanaman='';
            if(empty($senyawa)) $senyawa='';
            
        }
    ?>
    <div class="row">
        <div class="col-md-12" id="input_senyawa">
            <h2>Data Senyawa Tanaman</h2>
            <button class="btn btn-info"><i class=" fa fa-plus-circle "></i> TAMBAH DATA</button>
        </div>
    </div>
    <!-- /. ROW  -->
    <hr />
    <?php
        if (!empty($_SESSION['senyawa_flash'])) {
            $flash = $_SESSION['senyawa_flash'];
            unset($_SESSION['senyawa_flash']);
            $alertClass = ($flash['type'] ?? '') === 'success' ? 'alert-success' : 'alert-danger';
            $iconClass = ($flash['type'] ?? '') === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
            echo '<div class="alert ' . $alertClass . ' alert-dismissible" role="alert" style="margin-bottom: 18px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <i class="fa ' . $iconClass . '"></i> <strong>' . htmlspecialchars($flash['title'] ?? '', ENT_QUOTES, 'UTF-8') . '</strong> ' . htmlspecialchars($flash['msg'] ?? '', ENT_QUOTES, 'UTF-8') . '
            </div>';
        }
    ?>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Data Senyawa Tanaman 
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="coba_senyawa">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tanaman</th>
                                    <th>Senyawa</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $jumlahDataPerHalaman=10;
                                    $result=mysqli_query($link,"SELECT * FROM data_senyawa");
                                    $jumlahData=mysqli_num_rows($result);
                                    $jumlahHalaman=ceil($jumlahData/$jumlahDataPerHalaman);
                                    $halamanAktif=(isset($_GET["page"])) ? $_GET["page"] : 1;
                                    //halamanAktif = 2, awalData = 10
                                    //halamanAktif = 3, awalData = 20
                                    $awalData=($jumlahDataPerHalaman*$halamanAktif)-$jumlahDataPerHalaman;
                                    //var_dump($halamanAktif);

                                    global $link;
                                    $nomor= $awalData + 1;
                                    if(!ISSET($_POST['cari'])) {
                                    $q=mysqli_query($link,"SELECT id_senyawa,nama_tanaman,senyawa
                                                    FROM data_senyawa ORDER BY id_senyawa ASC LIMIT $awalData, $jumlahDataPerHalaman"); 
                                    while($d=mysqli_fetch_array($q)) {
                                        $namaEsc = htmlspecialchars($d[1] ?? '', ENT_QUOTES, 'UTF-8');
                                        $pdfName = $d[2] ?? '';
                                        $pdfPath = "../senyawa/" . $pdfName;
                                        $ver = ($pdfName !== '' && file_exists($pdfPath)) ? filemtime($pdfPath) : time();
                                        $pdfUrl = "../senyawa/" . rawurlencode($pdfName) . "?v=" . $ver;
                                        $pdfNameEsc = htmlspecialchars($pdfName, ENT_QUOTES, 'UTF-8');
                                        echo"<tr>
                                            <td>$nomor</td>
                                            <td>$namaEsc</td>
                                            <td>
                                                <a href='$pdfUrl' data-filename='$pdfNameEsc' target='_blank' class='clicklink btn btn-info btn-sm'>Detail</a>
                                            </td>
                                            
                                            <td>
                                                <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                            </td>
                                        </tr>";
                                        $nomor++;
                                    }}?>
                                    <?php
                                        if(ISSET($_POST['cari'])) {
                                            $searchEsc = mysqli_real_escape_string($link, $_POST['search'] ?? '');
                                            $q=mysqli_query($link,"SELECT id_senyawa,nama_tanaman,senyawa
                                            FROM data_senyawa WHERE nama_tanaman LIKE '%$searchEsc%' 
                                            "); 
                                            while($d=mysqli_fetch_array($q)) {
                                                $namaEsc = htmlspecialchars($d[1] ?? '', ENT_QUOTES, 'UTF-8');
                                                $pdfName = $d[2] ?? '';
                                                $pdfPath = "../senyawa/" . $pdfName;
                                                $ver = ($pdfName !== '' && file_exists($pdfPath)) ? filemtime($pdfPath) : time();
                                                $pdfUrl = "../senyawa/" . rawurlencode($pdfName) . "?v=" . $ver;
                                                $pdfNameEsc = htmlspecialchars($pdfName, ENT_QUOTES, 'UTF-8');
                                                echo"<tr>
                                                <td>$nomor</td>
                                                <td>$namaEsc</td>
                                                <td>
                                                <a href='$pdfUrl' data-filename='$pdfNameEsc' target='_blank' class='clicklink btn btn-info btn-sm'>Detail</a>
                                                </td>
                                                <td>
                                                    <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                    <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                                </td>
                                            </tr>";
                                            $nomor++;
                                        }}
                                    ?>

                            </tbody>
                        </table>
                        </div>
                    
                </div>
                <div class="row">
                    <!-- NAVIGASI -->
                    <ul class="pagination">
                        <?php if($halamanAktif > 1) : ?>
                            <li class="page-item"><a class="page-link" href="?halaman=datasenyawa&page=<?= $halamanAktif - 1; ?>">«</a></li>
                        <?php endif; ?>
                        
                        <?php
                            // Hitung halaman awal dan akhir yang akan ditampilkan
                            $mulai = max(1, $halamanAktif - 2);
                            $akhir = min($mulai + 4, $jumlahHalaman);
                            
                            // Loop untuk menampilkan 5 halaman terakhir
                            for ($i = $mulai; $i <= $akhir; $i++) :
                        ?>
                            <li class="page-item <?php echo ($i == $halamanAktif) ? 'active' : ''; ?>">
                                <a class="page-link" href="index.php?halaman=datasenyawa&page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item"><a class="page-link" href="index.php?halaman=datasenyawa&page=<?= $halamanAktif + 1; ?>">»</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Modal Structure -->
                <div id="senyawaModal" class="modal fade" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="ml-auto d-flex align-items-center">
                                    <h5 class="modal-title">Senyawa Aktif</h5>         
                                    <a id="download-link" href="#" download class="btn btn-primary ml-auto">Download</a>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>                            
                            <div class="modal-body" id="pdf-render-container">
                            </div>
                            
                        </div>
                    </div>
                </div>


                
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <!-- /. ROW  -->
    <!-- SCRIPT BUTTON -->
    <script language="javascript">
        $(document).ready(function(e){
            $("#coba_senyawa .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href ="index.php?halaman=editsenyawa&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk);
            });
            
            $("#coba_senyawa .btn-danger").click(function(e){
                pk = $(this).attr('data-pk');
                var namaTanaman = $(this).closest('tr').find('td:eq(1)').text().trim();
                $("#myModal").modal('show');
                $("#myModal .modal-body").text('Yakin ingin menghapus data senyawa "' + (namaTanaman || ('ID #' + pk)) + '"?');
                $("#myModal .modal-footer button:nth-child(1)").off('click').on('click', function(e) {
                    window.location.href = "index.php?halaman=datasenyawa&p=hapus&pk=" + pk;
                });
                console.log("klik tombol hapus dg pk: "+pk);
            });
            $("#input_senyawa .btn-info").click(function(e){
                window.location.href ="index.php?halaman=inputsenyawa"
            });
        });
    </script>
    <!-- PDF.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.5.207/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.5.207/pdf.worker.min.js"></script>

    <script>
      $(document).ready(function() {
        // Event handler untuk link senyawa
        $(document).on('click', '.clicklink', function() {
            var fileName = $(this).attr('href'); // Ambil URL file PDF lengkap dengan cache-buster (?v=...)
            var rawPdfName = $(this).attr('data-filename') || '';
            var namaDaun = $(this).closest('tr').find('td:eq(1)').text(); // Ambil nama daun dari tabel
            
            // Set judul modal dengan nama daun yang dipilih
            $('#senyawaModal').find('.modal-title').text("Senyawa Aktif - " + namaDaun);
            
            // Set href dan nama file unduhan agar tidak ter-cache browser
            $('#download-link').attr('href', fileName);
            if (rawPdfName) {
                $('#download-link').attr('download', rawPdfName);
            }
    
            // Kosongkan container PDF
            $('#pdf-render-container').empty();
    
            // Tampilkan modal
            $('#senyawaModal').modal('show');
    
            // Load and render PDF using PDF.js
            pdfjsLib.getDocument(fileName).promise.then(function(pdfDoc) {
                // Render each page
                for (var pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                    renderPage(pdfDoc, pageNum);
                }
            }).catch(function(error) {
                console.error("Error loading PDF: " + error);
            });
    
            // Mencegah link default diikuti (buka file PDF dalam tab baru)
            return false;
        });
    
        function renderPage(pdfDoc, pageNum) {
            // Create a canvas element
            var canvas = document.createElement('canvas');
            canvas.id = 'pdf-canvas-' + pageNum;
            canvas.style.width = '100%';
            var ctx = canvas.getContext('2d');
    
            // Append the canvas to the container
            $('#pdf-render-container').append(canvas);
    
            // Render the page on the canvas
            pdfDoc.getPage(pageNum).then(function(page) {
                var viewport = page.getViewport({ scale: 1 });
                canvas.height = viewport.height;
                canvas.width = viewport.width;
    
                var renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                page.render(renderContext);
            });
        }
    });



    </script>
    
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
    
<?php
    }
    function inputsenyawa() {
?>
    <center><h2>INPUT DATA</h2></center>
    <?php
        global $link;
        $nama_tanaman = '';
        $senyawa = '';
        $val = 'save';

        if(isset($_POST['tombol'])) {
            $tombol = $_POST['tombol'];
            if($tombol == 'save') {
                $nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
                $senyawa_folder = "../senyawa/";
                if (!is_dir($senyawa_folder)) {
                    @mkdir($senyawa_folder, 0775, true);
                }

                $uploadErr = null;
                if (isset($_FILES['senyawa']) && $_FILES['senyawa']['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($_FILES['senyawa']['error'] !== UPLOAD_ERR_OK) {
                        $uploadErr = "Gagal mengunggah file PDF (kode error: " . (int)$_FILES['senyawa']['error'] . ").";
                    } else {
                        $origName = basename($_FILES['senyawa']['name']);
                        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                        if ($ext !== 'pdf') {
                            $uploadErr = "Format file harus berupa PDF (.pdf).";
                        } else {
                            $filesave = $senyawa_folder . $origName;
                            if (file_exists($filesave)) {
                                @unlink($filesave);
                            }
                            if (move_uploaded_file($_FILES['senyawa']['tmp_name'], $filesave)) {
                                clearstatcache(true, $filesave);
                                $senyawa = $origName;
                            } else {
                                $uploadErr = "File PDF gagal dipindahkan ke folder penyimpanan.";
                            }
                        }
                    }
                }

                if ($uploadErr !== null) {
                    echo "<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> " . htmlspecialchars($uploadErr, ENT_QUOTES, 'UTF-8') . "
                    </div>";
                } else {
                    $nama_esc = mysqli_real_escape_string($link, $nama_tanaman);
                    $senyawa_esc = mysqli_real_escape_string($link, $senyawa);
                    $ok = mysqli_query($link, "INSERT INTO data_senyawa (nama_tanaman, senyawa) VALUES ('$nama_esc', '$senyawa_esc')");

                    if ($ok && mysqli_affected_rows($link) > 0) {
                        $_SESSION['senyawa_flash'] = [
                            'type' => 'success',
                            'title' => 'Data Berhasil Ditambahkan!',
                            'msg' => 'Data senyawa "' . $nama_tanaman . '"' . (!empty($senyawa) ? ' (file: ' . $senyawa . ')' : '') . ' telah berhasil disimpan.'
                        ];
                        echo "<script>window.location.replace('index.php?halaman=datasenyawa')</script>
                        <div class=\"alert alert-success alert-dismissible\">
                        <button type=button class=close data-dismiss=alert>&times;</button>
                        <i class=\"fa fa-check-circle\"></i> <strong>Data Berhasil Ditambahkan!</strong> Data berhasil disimpan....
                        </div>";
                        $nama_tanaman = '';
                        $senyawa = '';
                    } else {
                        echo "<div class=\"alert alert-danger alert-dismissible\">
                        <button type=button class=close data-dismiss=alert>&times;</button>
                        <i class=\"fa fa-exclamation-triangle\"></i> <strong>Gagal Menambahkan Data!</strong> Data gagal disimpan: " . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8') . "
                        </div>";
                    }
                }
            }
        }
    ?>
    <form method="post" enctype="multipart/form-data" role="form" id="inputsenyawa">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nama">Nama Tanaman</label>
                        <input type="text" class="form-control" name="nama_tanaman" placeholder="Nama Tanaman" required="required" value="<?php echo htmlspecialchars($nama_tanaman, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nama">Senyawa (File PDF)</label>
                        <input type="file" class="form-control-file" name="senyawa" accept=".pdf,application/pdf">
                    </div> 
                </div>
            </div>
            
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val; ?>"><i class="fa fa-save"></i> Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datasenyawa"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>

<?php
    }
    function editsenyawa() {
?>
    <center><h2>EDIT DATA</h2></center>
    <br>
    <?php
        global $link;
        $pk = isset($_GET['pk']) ? (int)$_GET['pk'] : (isset($_POST['pk']) ? (int)$_POST['pk'] : 0);
        $nama_tanaman = '';
        $senyawa = '';
        $val = 'update';

        // Ambil data lama terlebih dahulu agar file PDF lama tetap aman jika tidak diganti
        if ($pk > 0) {
            $qOld = mysqli_query($link, "SELECT id_senyawa, nama_tanaman, senyawa FROM data_senyawa WHERE id_senyawa='$pk'");
            if ($qOld && ($dOld = mysqli_fetch_row($qOld))) {
                $nama_tanaman = $dOld[1] ?? '';
                $senyawa = $dOld[2] ?? '';
            }
        }

        if(isset($_POST['tombol'])) {
            $tombol = $_POST['tombol'];
            if($tombol == 'update' || $tombol == 'save') {
                $nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
                $senyawa_folder = "../senyawa/";
                if (!is_dir($senyawa_folder)) {
                    @mkdir($senyawa_folder, 0775, true);
                }

                $uploadErr = null;
                $uploadedNewPdf = false;
                if (isset($_FILES['senyawa']) && $_FILES['senyawa']['error'] !== UPLOAD_ERR_NO_FILE) {
                    if ($_FILES['senyawa']['error'] !== UPLOAD_ERR_OK) {
                        $uploadErr = "Gagal mengunggah file PDF (kode error: " . (int)$_FILES['senyawa']['error'] . ").";
                    } else {
                        $origName = basename($_FILES['senyawa']['name']);
                        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                        if ($ext !== 'pdf') {
                            $uploadErr = "Format file harus berupa PDF (.pdf).";
                        } else {
                            $filesave = $senyawa_folder . $origName;
                            if (file_exists($filesave)) {
                                @unlink($filesave);
                            }
                            if (move_uploaded_file($_FILES['senyawa']['tmp_name'], $filesave)) {
                                clearstatcache(true, $filesave);
                                $senyawa = $origName;
                                $uploadedNewPdf = true;
                            } else {
                                $uploadErr = "File PDF gagal disimpan ke folder ../senyawa/.";
                            }
                        }
                    }
                }

                if ($uploadErr !== null) {
                    echo "<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <i class=\"fa fa-exclamation-triangle\"></i> <strong>Gagal Mengedit Data!</strong> " . htmlspecialchars($uploadErr, ENT_QUOTES, 'UTF-8') . "
                    </div>";
                } elseif ($pk <= 0) {
                    echo "<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <i class=\"fa fa-exclamation-triangle\"></i> <strong>Gagal Mengedit Data!</strong> ID data senyawa tidak ditemukan.
                    </div>";
                } else {
                    $nama_esc = mysqli_real_escape_string($link, $nama_tanaman);
                    $senyawa_esc = mysqli_real_escape_string($link, $senyawa);
                    $ok = mysqli_query($link, "UPDATE data_senyawa SET nama_tanaman='$nama_esc', senyawa='$senyawa_esc' WHERE id_senyawa='$pk'");

                    if ($ok) {
                        $pdfInfo = $uploadedNewPdf ? ' dengan file PDF terbaru (' . $senyawa . ')' : '';
                        $_SESSION['senyawa_flash'] = [
                            'type' => 'success',
                            'title' => 'Data Berhasil Diedit!',
                            'msg' => 'Data senyawa "' . $nama_tanaman . '" berhasil diperbarui' . $pdfInfo . '.'
                        ];
                        echo "<script>window.location.replace('index.php?halaman=datasenyawa')</script>
                        <div class=\"alert alert-success alert-dismissible\">
                        <button type=button class=close data-dismiss=alert>&times;</button>
                        <i class=\"fa fa-check-circle\"></i> <strong>Data Berhasil Diedit!</strong> Data berhasil diperbarui.
                        </div>";
                    } else {
                        echo "<div class=\"alert alert-danger alert-dismissible\">
                        <button type=button class=close data-dismiss=alert>&times;</button>
                        <i class=\"fa fa-exclamation-triangle\"></i> <strong>Gagal Mengedit Data!</strong> Perubahan gagal disimpan ke database: " . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8') . "
                        </div>";
                    }
                }
                $val = 'update';
            }
        }
        elseif(isset($_GET['p'])) {
            $p = $_GET['p'];
            if($p == 'hapus') {
                $delName = !empty($nama_tanaman) ? $nama_tanaman : "ID #$pk";
                $delOk = ($pk > 0) ? mysqli_query($link, "DELETE FROM data_senyawa WHERE id_senyawa='$pk'") : false;
                if ($delOk && mysqli_affected_rows($link) > 0) {
                    $_SESSION['senyawa_flash'] = [
                        'type' => 'success',
                        'title' => 'Data Dihapus!',
                        'msg' => 'Data senyawa "' . $delName . '" telah berhasil dihapus.'
                    ];
                } else {
                    $_SESSION['senyawa_flash'] = [
                        'type' => 'danger',
                        'title' => 'Gagal Menghapus!',
                        'msg' => 'Data senyawa gagal dihapus atau tidak ditemukan.'
                    ];
                }
                echo "<script>window.location.replace('index.php?halaman=datasenyawa')</script>";
                return;
            }
            elseif($p == 'edit') {
                $val = 'update';
            }
            else {
                header("location:index.php");
            }
        }
        else {
            $val = 'update';
        }
    ?>
    <div class="panel-heading">
        <div class="alert alert-info"><h4>PERHATIAN..!!! </h4>
        <p>Anda dapat memperbarui Nama Tanaman dan/atau mengganti file PDF senyawa. Jika tidak memilih file PDF baru, file PDF sebelumnya tetap tersimpan.</p></div>
    </div>
    <form method="post" action="index.php?halaman=editsenyawa&amp;p=edit&amp;pk=<?php echo $pk; ?>" enctype="multipart/form-data" role="form" id="inputsenyawa">
        <input type="hidden" name="pk" value="<?php echo $pk; ?>">
        <div class="box-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nama">Nama Tanaman</label>
                        <input type="text" class="form-control" name="nama_tanaman" placeholder="Nama Tanaman" required="required" value="<?php echo htmlspecialchars($nama_tanaman, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="nama">Senyawa (File PDF)</label>
                        <?php if (!empty($senyawa)):
                            $editPdfVer = file_exists("../senyawa/" . $senyawa) ? filemtime("../senyawa/" . $senyawa) : time();
                        ?>
                            <p class="help-block" style="margin-bottom: 8px;">
                                File PDF saat ini: <strong><?php echo htmlspecialchars($senyawa, ENT_QUOTES, 'UTF-8'); ?></strong>
                                (<a href="../senyawa/<?php echo rawurlencode($senyawa) . '?v=' . $editPdfVer; ?>" target="_blank" rel="noopener">Lihat PDF</a>)
                            </p>
                        <?php endif; ?>
                        <input type="file" class="form-control-file" name="senyawa" accept=".pdf,application/pdf">
                    </div> 
                </div>
            </div>
            
            <button type="submit" name="tombol" class="btn btn-primary" value="update"><i class="fa fa-save"></i> Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=datasenyawa"><i class="fa fa-backward"></i> Kembali ke Data Tanaman</a>

<?php
    }
    function dataartikel() {
?>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
    <?php
        global $link;
        //echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {

                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_artikel=$_POST['id_artikel'];
                $judul=$_POST['judul'];
                $tanggal=$_POST['tanggal'];
                $isi=$_POST['isi'];
                
                mysqli_query($link,"INSERT INTO artikel
                (id_artikel,judul,tanggal,isi,foto) VALUES 
                ('$id_artikel','$judul','$tanggal','$isi','$foto')");

                if(mysqli_affected_rows($link)>0) { 
                    echo " <script>window.location.replace('index.php?halaman=dataartikel')</script>
                    <div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Masuk tabel login....
                    </div>";
                }

                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> Gagal login....
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_artikel=$_POST['id_artikel'];
                $judul=$_POST['judul'];
                $tanggal=$_POST['tanggal'];
                $isi=$_POST['isi'];

                mysqli_query($link,"UPDATE artikel SET 
                judul='$judul', tanggal='$tanggal', isi='$isi', foto='$foto' WHERE id_artikel='$pk'");

                if(mysqli_affected_rows($link)>0) { 
                    echo " <script>window.location.replace('index.php?halaman=dataartikel')</script>
                    <div class=\"alert alert-success alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> berhasil diubah....
                    </div>";
                    $judul=''; $tanggal=''; $isi=''; $foto='';
                    $val='save';
                }
                else {
                    echo "<div class=\"alert alert-danger alert-dismissible fade show\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>FAILED!</strong> tidak ada perubahan....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM artikel WHERE id_artikel='$pk'");
                $val='save';
            }
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT judul,tanggal,isi,foto FROM artikel WHERE id_artikel='$pk'");
                $d=mysqli_fetch_row($q);
                $judul=$d[0];
                $tanggal=$d[1];
                $isi=$d[2];
                $foto=$d[3];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            if(empty($judul)) $judul='';
            if(empty($tanggal)) $tanggal='';
            if(empty($isi)) $isi='';
            if(empty($foto)) $foto='';
        }
    ?>
    <div class="row">
        <div class="col-md-12" id="artikel">
            <h2>Data Berita</h2>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <button class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH BERITA</button>
                <a href="../../#berita" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <br>
    <?php
        require_once __DIR__ . '/section_settings_helper.php';
        admin_render_section_settings_panel($link, [
            'table'       => 'berita_settings',
            'page'        => 'dataartikel',
            'flash_key'   => 'berita_flash',
            'panel_title' => 'Pengaturan Judul & Subjudul Bagian Berita (Tampil di Website)',
            'title_label' => 'Judul Utama Bagian Berita',
            'submit_name' => 'tombol_header_berita',
            'defaults'    => [
                'label_bagian'    => 'INFORMASI & KEBIJAKAN RISET',
                'judul_bagian'    => 'BERITA TERKINI',
                'subjudul_bagian' => 'Kabar pengembangan riset budidaya, regulasi pemerintah, dan inovasi flora perairan air tawar.',
            ],
        ]);
    ?>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Berita
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="artikel">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Berita</th>
                                    <th>Tanggal Penulisan</th>
                                    <th>Isi Berita</th>
                                    <th>Foto</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    
                                    global $link;
                                    $nomor=1;
                                    if(!ISSET($_POST['cari'])) {
                                    $q=mysqli_query($link,"SELECT id_artikel,judul,tanggal,isi,foto FROM artikel ORDER BY id_artikel"); 
                                    while($d=mysqli_fetch_row($q)) {
                                        $kata=$d['1'];
                                        $judul=substr($kata,0,150);
                                        $kata2=$d['3'];
                                        $isi=substr($kata2,0,300);
                                        echo "<tr>
                                            <td>$nomor</td>
                                            <td>$judul</td>
                                            <td>$d[2]</td>
                                            <td>$isi</td>
                                            <td><img src='../foto/$d[4]' width=100</td>
                                            <td>
                                                <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                            </td>
                                        </tr>";
                                        $nomor++;
                                    }
                                }
                                ?>
                                <?php
                                    if(ISSET($_POST['cari'])) {
                                        $search=$_POST['search'];
                                        $q=mysqli_query($link,"SELECT id_artikel,judul,tanggal,isi,foto FROM artikel WHERE judul LIKE '%$search%'"); 
                                        while($d=mysqli_fetch_row($q)) {
                                            $kata=$d['1'];
                                            $judul=substr($kata,0,100);
                                            $kata2=$d['3'];
                                            $isi=substr($kata2,0,100);
                                            echo "<tr>
                                                <td>$nomor</td>
                                                <td>$judul</td>
                                                <td>$d[2]</td>
                                                <td>$isi</td>
                                                <td><img src='../foto/$d[4]' width=100</td>
                                                <td>
                                                    <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                    <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                                </td>
                                            </tr>";
                                            $nomor++;
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <!-- /. ROW  -->
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#artikel .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=editartikel&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#artikel .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data artikel username "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=dataartikel&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
            $("#artikel .btn-info").click(function(e){
                window.location.href="index.php?halaman=artikel"
            });
        });
    </script>
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>

<?php
    }
    function artikel() {
?>
    <?php
        global $link;
        echo "<BR>";
        if(isset($_POST['tombol'])) {
            $tombol=$_POST['tombol'];
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_artikel=$_POST['id_artikel'];
                $judul=$_POST['judul'];
                $tanggal=$_POST['tanggal'];
                $isi=$_POST['isi'];
                
                mysqli_query($link,"INSERT INTO artikel
                (id_artikel,judul,tanggal,isi,foto) VALUES 
                ('$id_artikel','$judul','$tanggal','$isi','$foto')");

                if(mysqli_affected_rows($link)>0){
                    echo" <script>window.location.replace('index.php?halaman=dataartikel')</script>
                    <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    $judul=''; $tanggal=''; $isi=''; $foto='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])) {
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM artikel WHERE id_artikel='$pk'");
                $val='save';
            }
            
            elseif($p=='edit') {
                $q=mysqli_query($link,"SELECT judul,tanggal,isi,foto FROM artikel WHERE id_artikel='$pk'");
                $d=mysqli_fetch_row($q);
                $judul=$d[0];
                $tanggal=$d[1];
                $isi=$d[2];
                $foto=$d[3];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($judul)) $judul='';
            if(empty($tanggal)) $tanggal='';
            if(empty($isi)) $isi='';
            if(empty($foto)) $foto='';
        }
    ?>
    <div class="row">
        <div class="col-md-12 text-center" id="input">
        <h2>TULIS BERITA</h2>
        </div>
    </div>
    
    
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Judul</label>
                        <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="judul" placeholder="" required="required"><?php echo $judul?></textarea>
                    </div>
                </div>
                <div class="col-md-2">
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tanggal Penulisan</label>
                        <input type="date" class="form-control" name="tanggal" placeholder="Tanggal Penulisan"  value="<?php echo $tanggal?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto Berita</label>
                        <input type="file" class="form-control-file" name="foto"  value="<?php echo $foto?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Isi</label>
                        <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="isi" placeholder="" ><?php echo $isi?></textarea>
                    </div>
                </div>
                <div class="col-md-2">
                </div>
            </div>
            <div id="artikel">
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
            </div>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=dataartikel"><i class="fa fa-backward"></i> Kembali ke Data Berita</a>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#artikel .btn-primary").click(function(e){
                window.location.href="index.php?halaman=dataartikel"
            });
        });
    </script>

<?php
    }
    function editartikel() {
?>
    <div class="row">
        <div class="col-md-12 text-center" id="input">
        <h2>EDIT BERITA</h2>
        </div>
    </div>
    <?php
global $link;
echo "";
if (isset($_POST['tombol'])) {
    $tombol = $_POST['tombol'];
    //echo "cek tombol:$tombol";
    if ($tombol == 'update') {
        $pk = $_GET['pk'];
        
        $folder = "../foto/";
        $foto = $_FILES['foto']['name'];
        
        // Check if a new image is uploaded
        if (!empty($foto)) {
            // tentukan ukuran width yang diharapkan
            $width_size = 360;
            
            // tentukan di mana image akan ditempatkan setelah diupload
            $filesave = $folder . $foto;
            move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
            
            // mendapatkan ukuran width dan height dari image
            list($width, $height) = getimagesize($filesave);
            
            // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
            $k = $width / $width_size;
            
            // menentukan width yang baru
            $newwidth = $width / $k;
            
            // menentukan height yang baru
            $newheight = $height / $k;
            
            // fungsi untuk membuat image yang baru
            $thumb = imagecreatetruecolor($newwidth, $newheight);
            $source = imagecreatefromjpeg($filesave);
            
            // men-resize image yang baru
            imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
            
            // menyimpan image yang baru
            imagejpeg($thumb, $filesave);
            
            imagedestroy($thumb);
            imagedestroy($source);
        } else {
            // If no new image is uploaded, keep the existing image
            $foto_query = mysqli_query($link, "SELECT foto FROM artikel WHERE id_artikel='$pk'");
            $foto_data = mysqli_fetch_assoc($foto_query);
            $foto = $foto_data['foto'];
        }
        
        
        $judul = $_POST['judul'];
        $tanggal = $_POST['tanggal'];
        $isi = $_POST['isi'];
        
        mysqli_query($link, "UPDATE artikel SET 
            judul='$judul', tanggal='$tanggal', isi='$isi', foto='$foto' WHERE id_artikel='$pk'");
        
        if (mysqli_affected_rows($link) > 0) {
            echo "<script>window.location.replace('index.php?halaman=dataartikel')</script>
            <div class=\"alert alert-success alert-dismissible\">
            <button type=button class=close data-dismiss=alert>&times;</button>
            <strong>Success!</strong> data berhasil diubah
            </div>";
            $judul = '';
            $tanggal = '';
            $isi = '';
            $foto = '';
            $val = 'save';
        } else {
            echo "<div class=\"alert alert-danger alert-dismissible\">
            <button type=button class=close data-dismiss=alert>&times;</button>
            <strong>Failed!</strong> data gagal diubah....
            </div>";
        }
    }
} elseif (isset($_GET['p'])) {
    $p = $_GET['p'];
    $pk = $_GET['pk'];
    if ($p == 'hapus') {
        mysqli_query($link, "DELETE FROM artikel WHERE id_artikel='$pk'");
        $val = 'save';
    } elseif ($p == 'edit') {
        $q = mysqli_query($link, "SELECT judul, tanggal, isi, foto FROM artikel WHERE id_artikel='$pk'");
        $d = mysqli_fetch_row($q);
        $judul = $d[0];
        $tanggal = $d[1];
        $isi = $d[2];
        $foto = $d[3];
        $val = 'update';
    } else {
        header("location:index.php");
    }
} else {
    $val = 'save';
    if (empty($judul)) $judul = '';
    if (empty($tanggal)) $tanggal = '';
    if (empty($isi)) $isi = '';
    if (empty($foto)) $foto = '';
}
?>

<div class="panel-heading">
    <div class="alert alert-info">
        <h4>PERHATIAN..!!!</h4>
        <p>Setiap melakukan EDIT DATA, dimohon untuk mengisi seluruh data (terutama data file seperti Foto Berita. Agar ketika update data, data-data tersebut tidak kosong. Terima Kasih)</p>
    </div>
</div>
<br>
<form method="post" enctype="multipart/form-data" role="form">
    <div class="box-body">
        <div class="row">
            <div class="col-md-10">
                <div class="form-group">
                    <label for="nama">Judul</label>
                    <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="judul" placeholder="" required="required"><?php echo $judul ?></textarea>
                </div>
            </div>
            <div class="col-md-2"></div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="nama">Tanggal Penulisan</label>
                    <input type="date" class="form-control" name="tanggal" placeholder="Tanggal Penulisan" value="<?php echo $tanggal ?>">
                </div>
            </div>
            <div class="col-md-9"></div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="nama">Foto Berita</label>
                    <input type="file" class="form-control-file" name="foto">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-10">
                <div class="form-group">
                    <label for="nama">Isi</label>
                    <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="isi" placeholder=""><?php echo $isi ?></textarea>
                </div>
            </div>
            <div class="col-md-2"></div>
        </div>
        <div id="artikel">
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val ?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </div>
</form>
<br>
<a href="index.php?halaman=dataartikel"><i class="fa fa-backward"></i> Kembali ke Data Berita</a>
<script language="javascript">
    $(document).ready(function(e) {
        $("#artikel .btn-primary").click(function(e) {
            window.location.href = "index.php?halaman=dataartikel"
        });
    });
</script>


<?php    
    }
    function cetak(){
?>
    <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        #pagination {
            display: flex;
            justify-content: flex-end;
            list-style: none;
            padding-right: 30px;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        #pagination button {
            padding: 5px 10px;
            text-decoration: none;
            color: #428bca;
            border: 1px solid #428bca;
            border-radius: 3px;
            cursor: pointer;
            margin: 0 5px;
        }

        #pagination button.active,
        #pagination button:hover {
            background-color: #428bca;
            color: #fff;
            border-color: #428bca;
        }
    </style>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Cetak QR Code Tanaman Kalimantan
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
        <form id="formCetakQR" action="jajal.php" method="post">
            <table class="table table-striped table-bordered table-hover text-center" id="cetak">
                <thead>
                    <tr>
                        <th style="width:80px;">NO</th>
                        <th style="width:120px;">SELECT</th>
                        <th>NAMA TANAMAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php   
                        global $link;
                        $nomor = 1;
                        if(!isset($_POST['cari'])) {
                            // Ubah kueri SQL untuk mengurutkan berdasarkan nama_daun
                            $q = mysqli_query($link, "SELECT id, nama_daun, id_spesies, id_ujungdaun, id_tepidaun, warna_tua, warna_muda, ukuran_panjang, ukuran_lebar, id_permukaan, id_dudukan, id_pangkal, id_bentuk, id_tulang, nama, panjang_dna, dna, foto FROM data ORDER BY nama_daun ASC"); 
                            while($d = mysqli_fetch_row($q)) {?>
                                <tr>
                                    <td><?php echo $nomor; ?></td>
                                    <td>
                                        <input type="checkbox" name="pilihan[]" value="<?php echo $d['0']; ?>" style="width:16px; height:16px; cursor:pointer;">
                                    </td>
                                    <td><?php echo $d['1']; ?></td>
                                </tr>
                    <?php 
                                $nomor++;
                            } 
                        }?>

                                       <?php   
                                       global $link;
                                        $nomor=1;
                                            if(ISSET($_POST['cari'])) {
                                                  $search=$_POST['search'];
                                            $q=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE nama_daun LIKE '%$search%'"); 
                                            while($d=mysqli_fetch_row($q)) {?>
                                    <tr>
                                        <td><?php echo "$nomor"; ?></td>
                                        <td>
                                            <input type="checkbox" name="pilihan[]" value="<?php echo $d['0']; ?>" style="width:16px; height:16px; cursor:pointer;">
                                        </td>
                                        <td>
                                            <?php echo$d['1'];?>
                                        </td>
                                    </tr>
                                              
                                       <?php 
                                       $nomor++;

                                   } }?>

                                </tbody>
                            </table>
                    </form>
                    </div>
                    
                </div>
                <div class="cetak-footer-bar">
                    <button type="submit" form="formCetakQR" class="btn btn-primary" value="kirim">PRINT</button>
                    <div id="pagination"></div>
                </div>
            </div>

            <!--End Advanced Tables -->
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const itemsPerPage = 10; // Ubah sesuai kebutuhan Anda
            const table = document.getElementById('cetak');
            const tbody = table.querySelector('tbody');
            const totalItems = tbody.querySelectorAll('tr').length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            let currentPage = 1;

            function showPage(page) {
                const startIndex = (page - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const rows = tbody.querySelectorAll('tr');

                rows.forEach(function(row, index) {
                    if (index >= startIndex && index < endIndex) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            function createPaginationButtons() {
                const paginationDiv = document.getElementById('pagination');
                const prevButton = document.createElement('button');
                prevButton.textContent = '«';
                prevButton.addEventListener('click', function() {
                    if (currentPage > 1) {
                        currentPage--;
                        showPage(currentPage);
                        updatePaginationButtons();
                    }
                });
                paginationDiv.appendChild(prevButton);

                const startPage = currentPage > 3 ? currentPage - 2 : 1;
                const endPage = Math.min(startPage + 4, totalPages);

                for (let i = startPage; i <= endPage; i++) {
                    const button = document.createElement('button');
                    button.textContent = i;
                    button.addEventListener('click', function() {
                        currentPage = i;
                        showPage(currentPage);
                        updatePaginationButtons();
                    });
                    paginationDiv.appendChild(button);
                }

                const nextButton = document.createElement('button');
                nextButton.textContent = '»';
                nextButton.addEventListener('click', function() {
                    if (currentPage < totalPages) {
                        currentPage++;
                        showPage(currentPage);
                        updatePaginationButtons();
                    }
                });
                paginationDiv.appendChild(nextButton);
            }

            function updatePaginationButtons() {
                const paginationDiv = document.getElementById('pagination');
                paginationDiv.innerHTML = ''; // Hapus tombol-tombol pagination yang ada

                createPaginationButtons(); // Buat ulang tombol pagination sesuai dengan halaman saat ini
            }

            createPaginationButtons();
            showPage(currentPage);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    const tbody = document.querySelector('tbody');
    let initialOrder = [];
    
    // Simpan urutan awal baris
    tbody.querySelectorAll('tr').forEach(function(row) {
        initialOrder.push(row);
    });

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                // Geser baris ke atas jika checkbox dipilih
                const row = this.closest('tr');
                tbody.insertBefore(row, tbody.firstChild);
            } else {
                // Kembalikan baris ke urutan awal jika checkbox dibatalkan
                const index = initialOrder.indexOf(this.closest('tr'));
                if (index !== -1) {
                    tbody.insertBefore(initialOrder[index], tbody.childNodes[index]);
                }
            }
        });
    });
});
    </script>


<?php 
    } 
    function home(){
        global $link;
        $dna = new dna;
        $link = $dna->koneksi();

        $countRows = function($table) use ($link) {
            $res = @mysqli_query($link, "SELECT COUNT(*) AS total FROM `$table`");
            if ($res && ($row = mysqli_fetch_assoc($res))) {
                return (int)$row['total'];
            }
            return 0;
        };

        $d_kalimantan = $countRows('data');
        $d_sulawesi   = $countRows('data_sulawesi');
        $d_dunia      = $countRows('dunia');
        $d_gulma      = $countRows('data_gulma');
        $d_senyawa    = $countRows('data_senyawa');
        $d_berita     = $countRows('artikel');
        $d_blog       = $countRows('blog');
        $d_galeri     = $countRows('galeri');
        $d_member     = $countRows('member');
        $d_user       = $countRows('login');
?>
    <div class="admin-dash-header">
        <div>
            <div class="admin-dash-badge">
                <i class="fa fa-leaf"></i>
                <span>CMS &amp; REPOSITORI HERBAQUATIC</span>
            </div>
            <h1 class="admin-dash-title">Dashboard Administrator</h1>
            <p class="admin-dash-sub">Akses cepat ke seluruh menu navigasi website, data tumbuhan akuatik, gulma, blog, galeri, cetak QR Code, dan pengaturan admin.</p>
        </div>
        <div class="admin-quick-pills">
            <a href="index.php?halaman=beranda" class="quick-pill-link"><i class="fa fa-home"></i> Kelola Beranda</a>
            <a href="index.php?halaman=kelolatentang" class="quick-pill-link"><i class="fa fa-info-circle"></i> Tentang Kami</a>
            <a href="index.php?halaman=visimisi" class="quick-pill-link"><i class="fa fa-bullseye"></i> Visi &amp; Misi</a>
            <a href="index.php?halaman=datamember" class="quick-pill-link"><i class="fa fa-users"></i> Data Member</a>
            <a href="index.php?halaman=dataartikel" class="quick-pill-link"><i class="fa fa-newspaper-o"></i> Data Berita</a>
            <a href="index.php?halaman=datablog" class="quick-pill-link"><i class="fa fa-book"></i> Blog / Cerita</a>
            <a href="index.php?halaman=datagaleri" class="quick-pill-link"><i class="fa fa-photo"></i> Galeri</a>
        </div>
    </div>

    <div class="dash-section-block">
        <div class="dash-section-heading">
            <i class="fa fa-bar-chart"></i>
            <span>Data Tanaman &amp; Konten Website</span>
        </div>
        <div class="dash-grid dash-grid-3">
            <a href="index.php?halaman=data" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-red set-icon">
                        <i class="fa fa-leaf"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_kalimantan; ?></p>
                        <p class="text-muted">TANAMAN KALIMANTAN</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datasulawesi" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-orange set-icon">
                        <i class="fa fa-leaf"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_sulawesi; ?></p>
                        <p class="text-muted">TANAMAN SULAWESI</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datadunia" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-yellow set-icon">
                        <i class="fa fa-globe"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_dunia; ?></p>
                        <p class="text-muted">TANAMAN DUNIA</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datagulma" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-gulma set-icon">
                        <i class="fa fa-pagelines"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_gulma; ?></p>
                        <p class="text-muted">DATA GULMA</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datasenyawa" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-green set-icon">
                        <i class="fa fa-tint"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_senyawa; ?></p>
                        <p class="text-muted">SENYAWA TANAMAN</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=dataartikel" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-biru set-icon">
                        <i class="fa fa-newspaper-o"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_berita; ?></p>
                        <p class="text-muted">DATA BERITA</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datablog" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-blog set-icon">
                        <i class="fa fa-book"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_blog; ?></p>
                        <p class="text-muted">BLOG / CERITA</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datagaleri" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-blue set-icon">
                        <i class="fa fa-photo"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_galeri; ?></p>
                        <p class="text-muted">GALERI</p>
                    </div>
                </div>
            </a>
            <a href="index.php?halaman=datamember" class="dash-card-link">
                <div class="panel panel-back noti-box">
                    <span class="icon-box bg-color-ungu set-icon">
                        <i class="fa fa-users"></i>
                    </span>
                    <div class="text-box">
                        <p class="main-text"><?php echo $d_member; ?></p>
                        <p class="text-muted">DATA MEMBER</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="dash-section-block">
        <div class="dash-section-heading">
            <i class="fa fa-th-large"></i>
            <span>Alat Admin</span>
        </div>
        <div class="dash-grid dash-grid-3">
            <div class="panel panel-back dash-shortcut-card dash-shortcut-multi">
                <div class="dash-shortcut-top">
                    <span class="dash-shortcut-icon is-terracotta">
                        <i class="fa fa-print"></i>
                    </span>
                    <div class="dash-shortcut-body">
                        <p class="dash-shortcut-title">Cetak QR Code</p>
                        <p class="dash-shortcut-desc">Cetak label QR data tanaman</p>
                    </div>
                </div>
                <div class="dash-sub-links">
                    <a href="index.php?halaman=cetak" class="dash-sub-pill">Kalimantan</a>
                    <a href="index.php?halaman=cetakk" class="dash-sub-pill">Sulawesi</a>
                    <a href="index.php?halaman=cetakkk" class="dash-sub-pill">Dunia</a>
                    <a href="index.php?halaman=cetakgulma" class="dash-sub-pill">Gulma</a>
                </div>
            </div>
            <a href="index.php?halaman=namaspesies" class="dash-card-link">
                <div class="panel panel-back dash-shortcut-card">
                    <span class="dash-shortcut-icon">
                        <i class="fa fa-database"></i>
                    </span>
                    <div class="dash-shortcut-body">
                        <p class="dash-shortcut-title">Data Master (Kalimantan)</p>
                        <p class="dash-shortcut-desc">Nama spesies &amp; karakter morfologi daun</p>
                    </div>
                    <i class="fa fa-angle-right dash-shortcut-arrow"></i>
                </div>
            </a>
            <a href="index.php?halaman=useraccount" class="dash-card-link">
                <div class="panel panel-back dash-shortcut-card">
                    <span class="dash-shortcut-icon is-slate">
                        <i class="fa fa-user"></i>
                    </span>
                    <div class="dash-shortcut-body">
                        <p class="dash-shortcut-title">User Account</p>
                        <p class="dash-shortcut-desc"><?php echo $d_user; ?> akun administrator terdaftar</p>
                    </div>
                    <i class="fa fa-angle-right dash-shortcut-arrow"></i>
                </div>
            </a>
        </div>
    </div>
<?php 
    }
    function namaspesies() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='simpen') {
                $nama_spesies = trim($_POST['nama_spesies'] ?? '');
                $nama_esc = mysqli_real_escape_string($link, $nama_spesies);
                $ok = mysqli_query($link, "INSERT INTO spesies(nama_spesies) VALUES ('$nama_esc')");
                
                if($ok && mysqli_affected_rows($link)>0){
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    $nama_spesies='';
                    $val='simpen';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>";
                    $val='simpen';
                }
            }
            elseif($tombol=='update') {
                $pk = (int)($_GET['pk'] ?? 0);
                $nama_spesies = trim($_POST['nama_spesies'] ?? '');
                $nama_esc = mysqli_real_escape_string($link, $nama_spesies);
                $ok = mysqli_query($link, "UPDATE spesies SET nama_spesies='$nama_esc' WHERE id_spesies='$pk'");
                if($ok) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $nama_spesies='';
                    $val='simpen';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                    $val='update';
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=(int)($_GET['pk'] ?? 0);
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM spesies WHERE id_spesies='$pk'");
                $nama_spesies='';
                $val='simpen';
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT nama_spesies FROM spesies WHERE id_spesies='$pk'");
                $d=mysqli_fetch_row($q);
                $nama_spesies=$d[0] ?? '';
                $val='update';
            }
            else header("location:index.php?halaman=namaspesies");
        }
        else{
            $val='simpen';
            if(empty($nama_spesies))$nama_spesies='';
        }
    ?>
    <h3>Input Nama Spesies</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Nama Spesies</label>
                        <input type="text" class="form-control" name="nama_spesies" placeholder="Nama Spesies" required="required" value="<?php echo $nama_spesies?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Spesies
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="dataspesies">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Spesies</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_spesies,nama_spesies FROM spesies ORDER BY id_spesies ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;?>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#dataspesies .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=namaspesies&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#dataspesies .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=namaspesies&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>

<?php 
    }
    function ujungdaun() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_ujungdaun=$_POST['id_ujungdaun'];
                $bentuk_ujungdaun=$_POST['bentuk_ujungdaun'];
                
                mysqli_query($link,"INSERT INTO ujungdaun(id_ujungdaun,bentuk_ujungdaun) 
                VALUES ('$id_ujungdaun','$bentuk_ujungdaun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $bentuk_ujungdaun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_ujungdaun=$_POST['id_ujungdaun'];
                $bentuk_ujungdaun=$_POST['bentuk_ujungdaun'];
                mysqli_query($link,"UPDATE ujungdaun SET
                bentuk_ujungdaun='$bentuk_ujungdaun' WHERE id_ujungdaun='$pk'");
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $bentuk_ujungdaun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM ujungdaun WHERE id_ujungdaun='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT bentuk_ujungdaun FROM 
                ujungdaun WHERE id_ujungdaun='$pk'");
                $d=mysqli_fetch_row($q);
                $bentuk_ujungdaun=$d[0];
                $val='update';
            }
            else header("location:view.php.php");
        }
        else {
            $val='masuk';
            if(empty($bentuk_ujungdaun))$bentuk_ujungdaun=' ';
        }
    ?>
    <h3>Input Bentuk Ujung Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Bentuk Ujung Daun</label>
                        <input type="text" class="form-control" name="bentuk_ujungdaun" placeholder="Bentuk Ujung Daun" required="required" value="<?php echo $bentuk_ujungdaun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Bentuk Ujung Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="dataujungdaun">
                            <thead>
                                <tr>
                                    <th>No ID</th>
                                    <th>Bentuk Ujung Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_ujungdaun,bentuk_ujungdaun FROM ujungdaun ORDER BY id_ujungdaun ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;
                                }?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#dataujungdaun .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=ujungdaun&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#dataujungdaun .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=ujungdaun&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
    
<?php 
    }
    function tepidaun() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_tepidaun=$_POST['id_tepidaun'];
                $tepi_daun=$_POST['tepi_daun'];
                
                mysqli_query($link,"INSERT INTO tepidaun(id_tepidaun,tepi_daun) VALUES ('$id_tepidaun','$tepi_daun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $tepi_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_tepidaun=$_POST['id_tepidaun'];
                $tepi_daun=$_POST['tepi_daun'];
                mysqli_query($link,"UPDATE tepidaun SET
                tepi_daun='$tepi_daun' WHERE id_tepidaun='$pk'");

                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $tepi_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM tepidaun WHERE id_tepidaun='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT tepi_daun FROM 
                tepidaun WHERE id_tepidaun='$pk'");
                $d=mysqli_fetch_row($q);
                $tepi_daun=$d[0];
                $val='update';
            }
            else header("location:view.php.php");
        }
        else {
            $val='masuk';
            if(empty($tepi_daun))$tepi_daun=' ';
        }
    ?>
    <h3>Input Tepi Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tambahkan Nama Tepi Daun</label>
                        <input type="text" class="form-control" name="tepi_daun" placeholder="Tepi Daun" required="required" value="<?php echo $tepi_daun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Tepi Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="datatepi">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tepi Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_tepidaun,tepi_daun FROM tepidaun ORDER BY id_tepidaun ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;?>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#datatepi .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=tepidaun&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#datatepi .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=tepidaun&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	
                    
                </div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>

<?php 
    }
    function permukaan() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_permukaan=$_POST['id_permukaan'];
                $permukaan_daun=$_POST['permukaan_daun'];
                
                mysqli_query($link,"INSERT INTO permukaan(id_permukaan,permukaan_daun) 
                VALUES ('$id_permukaan','$permukaan_daun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $permukaan_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_permukaan=$_POST['id_permukaan'];
                $permukaan_daun=$_POST['permukaan_daun'];
                mysqli_query($link,"UPDATE permukaan SET
                permukaan_daun='$permukaan_daun' WHERE id_permukaan='$pk'");

                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $permukaan_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM permukaan WHERE id_permukaan='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT permukaan_daun FROM 
                permukaan WHERE id_permukaan='$pk'");
                $d=mysqli_fetch_row($q);
                $permukaan_daun=$d[0];
                $val='update';
            }
            else header("location:view.php");
        }
        else {
            $val='masuk';
            if(empty($permukaan_daun))$permukaan_daun=' ';
        }
    ?>
    <h3>Input Permukaan Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tambahakan Permukaan Daun</label>
                        <input type="text" class="form-control" name="permukaan_daun" placeholder="Permukaan Daun" required="required" value="<?php echo $permukaan_daun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Permukaan Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="datapermukaan">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Permukaan Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_permukaan,permukaan_daun FROM permukaan ORDER BY id_permukaan ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;?>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#datapermukaan .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=permukaan&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#datapermukaan .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {

                    window.location.href="index.php?halaman=permukaan&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
<?php 
    }
    function dudukan() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_dudukan=$_POST['id_dudukan'];
                $dudukan_daun=$_POST['dudukan_daun'];
                
                mysqli_query($link,"INSERT INTO dudukan (id_dudukan,dudukan_daun) 
                VALUES ('$id_dudukan','$dudukan_daun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $dudukan_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_dudukan=$_POST['id_dudukan'];
                $dudukan_daun=$_POST['dudukan_daun'];
                mysqli_query($link,"UPDATE dudukan SET
                dudukan_daun='$dudukan_daun' WHERE id_dudukan='$pk'");

                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $dudukan_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM dudukan WHERE id_dudukan='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT dudukan_daun FROM 
                dudukan WHERE id_dudukan='$pk'");
                $d=mysqli_fetch_row($q);
                $dudukan_daun=$d[0];
                $val='update';
            }
            else header("location:view.php");
        }
        else {
            $val='masuk';
            if(empty($dudukan_daun))$dudukan_daun=' ';
        }
    ?>
    <h3>Input Dudukan Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tambahakan Dudukan Daun</label>
                        <input type="text" class="form-control" name="dudukan_daun" placeholder="Dudukan Daun" required="required" value="<?php echo $dudukan_daun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Dudukan Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="datadudukan">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Dudukan Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_dudukan,dudukan_daun FROM dudukan ORDER BY id_dudukan ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#datadudukan .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=dudukan&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#datadudukan .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=dudukan&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
<?php 
    }
    function pangkal() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_pangkal=$_POST['id_pangkal'];
                $pangkal_daun=$_POST['pangkal_daun'];
                
                mysqli_query($link,"INSERT INTO pangkal (id_pangkal,pangkal_daun) 
                VALUES ('$id_pangkal','$pangkal_daun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $pangkal_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_pangkal=$_POST['id_pangkal'];
                $pangkal_daun=$_POST['pangkal_daun'];
                mysqli_query($link,"UPDATE pangkal SET
                pangkal_daun='$pangkal_daun' WHERE id_pangkal='$pk'");

                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $pangkal_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM pangkal WHERE id_pangkal='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT pangkal_daun FROM 
                pangkal WHERE id_pangkal='$pk'");
                $d=mysqli_fetch_row($q);
                $pangkal_daun=$d[0];
                $val='update';
            }
            else header("location:view.php");
        }
        else {
            $val='masuk';
            if(empty($pangkal_daun))$pangkal_daun=' ';
        }
    ?>
    <h3>Input Pangkal Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tambahkan Pangkal Daun</label>
                        <input type="text" class="form-control" name="pangkal_daun" placeholder="Pangkal Daun" required="required" value="<?php echo $pangkal_daun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Pangkal Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="datapangkal">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pangkal Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_pangkal,pangkal_daun FROM pangkal ORDER BY id_pangkal ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;?>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#datapangkal .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=pangkal&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#datapangkal .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=pangkal&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
<?php 
    }
    function bentuk() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_bentuk=$_POST['id_bentuk'];
                $bentuk_daun=$_POST['bentuk_daun'];
                
                mysqli_query($link,"INSERT INTO bentuk (id_bentuk,bentuk_daun) 
                VALUES ('$id_bentuk','$bentuk_daun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $bentuk_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal MASUK...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_bentuk=$_POST['id_bentuk'];
                $bentuk_daun=$_POST['bentuk_daun'];
                mysqli_query($link,"UPDATE bentuk SET
                bentuk_daun='$bentuk_daun' WHERE id_bentuk='$pk'");

                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $bentuk_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM bentuk WHERE id_bentuk='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT bentuk_daun FROM 
                bentuk WHERE id_bentuk='$pk'");
                $d=mysqli_fetch_row($q);
                $bentuk_daun=$d[0];
                $val='update';
            }
            else header("location:view.php");
        }
        else {
            $val='masuk';
            if(empty($bentuk_daun))$bentuk_daun=' ';
        }
    ?>
    <h3>Input Bentuk Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tambahkan Bentuk Daun</label>
                        <input type="text" class="form-control" name="bentuk_daun" placeholder="Bentuk Daun" required="required" value="<?php echo $bentuk_daun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Bentuk Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="databentuk">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Bentuk Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_bentuk,bentuk_daun FROM bentuk ORDER BY id_bentuk ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                        echo "<tr>
                                            <td>$nomor</td>
                                            <td>$d[1]</td>
                                            <td>
                                                <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                                <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                            </td>
                                        </tr>";
                                        $nomor++;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#databentuk .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=bentuk&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#databentuk .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=bentuk&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>
<?php 
    }
    function tulang() {
?>
    <?php
        global $link;
        echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            if($tombol=='masuk') {
                $id_tulang=$_POST['id_tulang'];
                $tulang_daun=$_POST['tulang_daun'];
                
                mysqli_query($link,"INSERT INTO tulang (id_tulang,tulang_daun) 
                VALUES ('$id_tulang','$tulang_daun')");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil MASUK...
                    </div>";
                    $tulang_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal Masuk...
                    </div>";
                }   
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $id_tulang=$_POST['id_tulang'];
                $tulang_daun=$_POST['tulang_daun'];
                mysqli_query($link,"UPDATE tulang SET
                tulang_daun='$tulang_daun' WHERE id_tulang='$pk'");

                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $tulang_daun='';$val='masuk';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH...
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus'){
                mysqli_query($link,"DELETE FROM tulang WHERE id_tulang='$pk'");
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT tulang_daun FROM 
                tulang WHERE id_tulang='$pk'");
                $d=mysqli_fetch_row($q);
                $tulang_daun=$d[0];
                $val='update';
            }
            else header("location:view.php");
        }
        else {
            $val='masuk';
            if(empty($tulang_daun))$tulang_daun=' ';
        }
    ?>
    <h3>Input Tulang Daun</h3>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="nama">Tambahakan Tulang Daun</label>
                        <input type="text" class="form-control" name="tulang_daun" placeholder="Tulang Daun" required="required" value="<?php echo $tulang_daun?>">
                    </div>
                </div>
                <div class="col-md-9">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Kirim</button>
        </div>
    </form>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Tulang Daun
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="datatulang">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tulang Daun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $nomor=1;
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_tulang,tulang_daun FROM tulang ORDER BY id_tulang ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$nomor</td>
                                        <td>$d[1]</td>
                                        
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            <button type=button class=\"btn btn-danger btn-sm\" data-pk='$d[0]' data-toggle=modal data-target=myModal>Hapus</button>
                                        </td>
                                    </tr>";
                                    $nomor++;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#datatulang .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=tulang&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#datatulang .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data nomor "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=tulang&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
        });
    </script>
    <!-- MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Hapus Data</h4>
                    
                </div>
                    
                <!-- Modal body -->
                <div class="modal-body">	</div>
                    
                <!-- Modal footer -->
                <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Ya</button>
                    <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" >Tidak</button>
                </div>
            </div>
        </div>
    </div>

<?php 
    }
    function profil() {
?>
<style>
        /* CSS untuk mengatur teks dalam tabel berada di atas */
        .table tbody > tr > td {
            vertical-align: top;
            text-align: center;
        }
    </style>
    <?php
        global $link;
        //echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            //echo "cek tombol:$tombol";
            if($tombol=='update') {
                $pk=$_GET['pk'];
                $folder = "../foto/";
                $foto = $_FILES['foto']['name'];
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                 
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $filesave);
                 
                // menentukan nama image setelah dibuat
                //$resize_image = $folder . "resize_" . uniqid(rand()) . ".jpg";
                 
                // mendapatkan ukuran width dan height dari image
                list( $width, $height ) = getimagesize($filesave);
                 
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                 
                // menentukan width yang baru
                $newwidth = $width / $k;
                 
                // menentukan height yang baru
                $newheight = $height / $k;
                 
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                 
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                 
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                 
                imagedestroy($thumb);
                imagedestroy($source);
                
                $id_about=$_POST['id_about'];
                $visi=$_POST['visi'];
                $misi=$_POST['misi'];
                $judul_about=$_POST['judul_about'];
                $isi_about=$_POST['isi_about'];

                mysqli_query($link,"UPDATE about SET
                visi='$visi', misi='$misi', judul_about='$judul_about', isi_about='$isi_about', foto_about='$foto' WHERE id_about='$pk'");
                
                if(mysqli_affected_rows($link)>0) {
                    echo" <script>window.location.replace('index.php?halaman=profil')</script>
                    <div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $visi=''; $misi=''; $judul_about=''; $isi_about=''; $foto_about=''; 
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='edit'){
                $q=mysqli_query($link,"SELECT visi,misi,judul_about,isi_about,foto_about FROM about WHERE id_about='$pk'");
                $d=mysqli_fetch_row($q);
                $visi=$d[0];
                $misi=$d[1];
                $judul_about=$d[2];
                $isi_about=$d[3];
                $foto_about=$d[4];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($visi))$visi=' ';
            if(empty($misi))$misi=' ';
            if(empty($judul_about))$judul_about=' ';
            if(empty($isi_about))$isi_about=' ';
            if(empty($foto_about))$foto_about=' ';
        }
    ?>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Halaman Profil
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center"  id="dataabout">
                            <thead>
                                <tr>
                                    <th>Visi</th>
                                    <th>Misi</th>
                                    <th>Judul</th>
                                    <th>Isi</th>
                                    <th>Foto</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    global $link;
                                    $q=mysqli_query($link,"SELECT id_about,visi,misi,judul_about,isi_about,foto_about FROM about ORDER BY id_about ASC"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$d[1]</td>
                                        <td>$d[2]</td>
                                        <td>$d[3]</td>
                                        <td>$d[4]</td>
                                        <td>
                                            <img src='../foto/$d[5]' width=100>
                                        </td>
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                        </td>
                                    </tr>";
                                }?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#dataabout .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=editprofil&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
        });
    </script>

<?php 
}
function editprofil() {
?>
    <div class="row">
        <div class="col-md-12 text-center" id="input">
            <h2>EDIT ABOUT</h2>
        </div>
    </div>

    <?php
    global $link;
    //echo"<BR>";
    if (isset($_POST['tombol'])) {
        $tombol = $_POST['tombol'];  
        //echo "cek tombol:$tombol";
        if ($tombol == 'update') {
            $pk = $_GET['pk'];
            $folder = "../foto/";
            $foto_about = $_FILES['foto_about']['name'];
            
            // Check if a new image is uploaded
            if (!empty($foto_about)) {
                // tentukan ukuran width yang diharapkan
                $width_size = 360;
                
                // tentukan di mana image akan ditempatkan setelah diupload
                $filesave = $folder . $foto_about;
                move_uploaded_file($_FILES['foto_about']['tmp_name'], $filesave);
                
                // mendapatkan ukuran width dan height dari image
                list($width, $height) = getimagesize($filesave);
                
                // mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
                $k = $width / $width_size;
                
                // menentukan width yang baru
                $newwidth = $width / $k;
                
                // menentukan height yang baru
                $newheight = $height / $k;
                
                // fungsi untuk membuat image yang baru
                $thumb = imagecreatetruecolor($newwidth, $newheight);
                $source = imagecreatefromjpeg($filesave);
                
                // men-resize image yang baru
                imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
                
                // menyimpan image yang baru
                imagejpeg($thumb, $filesave);
                
                imagedestroy($thumb);
                imagedestroy($source);
            } else {
                // If no new image is uploaded, keep the existing image
                $foto_query = mysqli_query($link, "SELECT foto_about FROM about WHERE id_about='$pk'");
                $foto_data = mysqli_fetch_assoc($foto_query);
                $foto_about = $foto_data['foto_about'];
            }

            $visi = $_POST['visi'];
            $misi = $_POST['misi'];
            $judul_about = $_POST['judul_about'];
            $isi_about = $_POST['isi_about'];

            mysqli_query($link, "UPDATE about SET
                visi='$visi', misi='$misi', judul_about='$judul_about', isi_about='$isi_about', foto_about='$foto_about' WHERE id_about='$pk'");

            if (mysqli_affected_rows($link) > 0) {
                echo "<script>window.location.replace('index.php?halaman=profil')</script>
                <div class=\"alert alert-success alert-dismissible\">
                <button type=button class=close data-dismiss=alert>&times;</button>
                <strong>Success!</strong> Data Berhasil DIUBAH...
                </div>";
                $visi = ''; 
                $misi = ''; 
                $judul_about = ''; 
                $isi_about = ''; 
                $foto_about = ''; 
                $val = 'save';
            } else {
                echo "<div class=\"alert alert-danger alert-dismissible\">
                <button type=button class=close data-dismiss=alert>&times;</button>
                <strong>Failed!</strong> Data Gagal DIUBAH....
                </div>";
            }
        }
    } elseif (isset($_GET['p'])) {
        $p = $_GET['p'];
        $pk = $_GET['pk'];
        if ($p == 'edit') {
            $q = mysqli_query($link, "SELECT visi, misi, judul_about, isi_about, foto_about FROM about WHERE id_about='$pk'");
            $d = mysqli_fetch_row($q);
            $visi = $d[0];
            $misi = $d[1];
            $judul_about = $d[2];
            $isi_about = $d[3];
            $foto_about = $d[4];
            $val = 'update';
        } else {
            header("location:index.php");
        }
    } else {
        $val = 'save';
        if (empty($visi)) $visi = '';
        if (empty($misi)) $misi = '';
        if (empty($judul_about)) $judul_about = '';
        if (empty($isi_about)) $isi_about = '';
        if (empty($foto_about)) $foto_about = '';
    }
    ?>
    <br>
    <div class="panel-heading">
        <div class="alert alert-info"><h4>PERHATIAN..!!! </h4>
        <p>Setiap melakukan EDIT DATA, dimohon untuk mengisi seluruh data (terutama data file seperti Foto About. Agar ketika update data, data-data tersebut tidak kosong. Terima Kasih) </p></div>
    </div>
    <br>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Visi</label>
                        <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="visi" required="required"><?php echo $visi ?></textarea>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Misi</label>
                        <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="misi" required="required"><?php echo $misi ?></textarea>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Judul</label>
                        <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="judul_about" required="required"><?php echo $judul_about ?></textarea>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Isi</label>
                        <textarea class="ckeditor" id="ckedtor" type="text" class="form-control" rows="2" name="isi_about" required="required"><?php echo $isi_about ?></textarea>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Foto About</label>
                        <input type="file" class="form-control-file" name="foto_about">                        
                    </div>
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="update"><a class="navpills" data-toggle="pill" href="#navpills"></a>Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=profil"><i class="fa fa-backward"></i> Kembali ke Data Profil</a>


<?php 
    }
    function useraccount() {
?>
<style>
    .container {
        border: 2px solid #007bff; /* Warna primary (misalnya biru) */
        padding: 15px; /* Jarak antara konten dan border */
        border-radius: 5px; /* Membuat sudut border sedikit melengkung */
        max-width: fit-content;
    }
    .container h3 {
        margin: 0px;
        font-weight: bold;
    }
    .container p {
        padding: 0px;
        margin-top: 5px;
        margin-bottom: 5px;
    }
</style>
    <?php
        global $link;
        
        //echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
                $user=$_POST['user'];
                $password=$_POST['password'];
                
                mysqli_query($link,"INSERT INTO login
                (user,password) VALUES 
                ('$user',MD5('$password')");

                if(mysqli_affected_rows($link)>0){
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    $user=''; $password='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $user=$_POST['user'];
                $password=$_POST['password'];

                mysqli_query($link,"UPDATE login SET
                user='$user',password=md5('$password') WHERE user='$pk'");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $user=''; $password='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM login WHERE user='$pk'");
                $val='save';
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT user,password FROM login WHERE user='$pk'");
                $d=mysqli_fetch_row($q);
                $user=$d[0];
                $password=$d[1];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($user))$user=' ';
            if(empty($password))$password=' ';
        }
    ?>
    <div class="row">
        <div class="col-md-12" id="akun">
            <h2>User Account</h2>
            <!-- <button class="btn btn-info"><i class=" fa fa-plus-circle "></i>TAMBAH USER</button> -->
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    USER ACCOUNT
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover text-center" id="akun">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    global $link;
                                    $q=mysqli_query($link,"SELECT user,password FROM login"); 
                                    while($d=mysqli_fetch_row($q)) {
                                    echo "<tr>
                                        <td>$d[0]</td>
                                        <td>$d[1]</td>
                                        <td>
                                            <button type=button class=\"btn btn-success btn-sm\" data-pk='$d[0]'>Edit</button>
                                            
                                        </td>
                                    </tr>";
                                }?>
                            </tbody>
                        </table>
                    </div>
                    <div class="container">
                        <h3>Notes :</h3>
                        <p>Password di atas sudah di-enkripsikan, tidak dapat digunakan untuk login. Password yang digunakan untuk login ialah password yang telah anda tetapkan.</p>
                    </div>
                </div>
            </div>
            <!--End Advanced Tables -->
        </div>
    </div>
    <script language="javascript"> 
        $(document).ready(function(e){
            $("#akun .btn-success").click(function(e){
                pk=$(this).attr('data-pk');
                window.location.href="index.php?halaman=edituseraccount&p=edit&pk="+pk;
                console.log("klik tombol edit dg pk: "+pk)
            });
            $("#akun .btn-danger").click(function(e){
                pk=$(this).attr('data-pk');
                $("#myModal").modal();
                $(".modal-body").text("Yakin hapus data username "+pk+"?");
                $(".modal-footer button:nth-child(1)").click(function(e) {
                    window.location.href="index.php?halaman=useraccount&p=hapus&pk="+pk;
                });
                console.log("klik tombol hapus dg pk: "+pk)
            });
            // $("#akun .btn-info").click(function(e){
            //     window.location.href="index.php?halaman=inputuseraccount"
            // });
        });
    </script>
    
    
    <!-- <?php 
    }
    function inputuseraccount() {
?>
    <?php
        global $link;
        
        //echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
                $user=$_POST['user'];
                $password=$_POST['password'];
                
                mysqli_query($link,"INSERT INTO login (user, password) VALUES ('$user', MD5('$password'))");

                if(mysqli_affected_rows($link)>0){
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    $user=''; $password='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $user=$_POST['user'];
                $password=$_POST['password'];

                mysqli_query($link,"UPDATE login SET
                user='$user',password=md5('$password') WHERE user='$pk'");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $user=''; $password='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='hapus') {
                mysqli_query($link,"DELETE FROM login WHERE user='$pk'");
                $val='save';
            }
            elseif($p=='edit'){
                $q=mysqli_query($link,"SELECT user,password FROM login WHERE user='$pk'");
                $d=mysqli_fetch_row($q);
                $user=$d[0];
                $password=$d[1];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $user        =  "";
            $password        =  "";
            $val      = "save";
            
        }
    ?>

<h3>Input User Account</h3>
        <br>
        <form method="post" enctype="multipart/form-data" role="form">
            <div class="form-group">
                <label for="nama">Username</label>
                <input type="text" class="form-control" placeholder="Username" name="user" value="<?php echo $user?>" autocomplete="off" >
                
            </div>
            <div class="form-group">
                <label for="pwd">Password</label>
                <input type="password" class="form-control" placeholder="Password" name="password"  value="<?php echo $password?>" autocomplete="off">
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val ?? 'save'; ?>">Save</button>
        </form>
        <br>
        <a href="index.php?halaman=useraccount"><i class="fa fa-backward"></i>Kembali ke User Account</a> -->

<?php 
    }
    function edituseraccount() {
?>
    <?php
        global $link;
        $user = ''; // Membuat variabel $user kosong
        $password = ''; // Membuat variabel $password kosong
        //echo"<BR>";
        if(isset($_POST['tombol'])){
            $tombol=$_POST['tombol'];  
            //echo "cek tombol:$tombol";
            if($tombol=='save') {
                $user=$_POST['user'];
                $password=$_POST['password'];
                
                mysqli_query($link,"INSERT INTO login
                (user,password) VALUES 
                ('$user',md5('$password'))");

                if(mysqli_affected_rows($link)>0){
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> data berhasil masuk
                    </div>";
                    $user=''; $password='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> data gagal masuk....
                    </div>";
                }
            }
            elseif($tombol=='update') {
                $pk=$_GET['pk'];
                $user=$_POST['user'];
                $password=$_POST['password'];

                mysqli_query($link,"UPDATE login SET
                user='$user',password=md5('$password') WHERE user='$pk'");
                
                if(mysqli_affected_rows($link)>0) {
                    echo"<div class=\"alert alert-success alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Success!</strong> Data Berhasil DIUBAH...
                    </div>";
                    $user=''; $password='';
                    $val='save';
                }
                else {
                    echo"<div class=\"alert alert-danger alert-dismissible\">
                    <button type=button class=close data-dismiss=alert>&times;</button>
                    <strong>Failed!</strong> Data Gagal DIUBAH....
                    </div>";
                }
            }
        }
        elseif(isset($_GET['p'])){
            $p=$_GET['p'];
            $pk=$_GET['pk'];
            if($p=='edit'){
                $q=mysqli_query($link,"SELECT user,password FROM login WHERE user='$pk'");
                $d=mysqli_fetch_row($q);
                $user=$d[0];
                $password=$d[1];
                $val='update';
            }
            else header("location:index.php");
        }
        else {
            $val='save';
            if(empty($user))$user=' ';
            if(empty($password))$password=' ';
        }
    ?>
    <div class="row">
        <div class="col-md-12 text-center" id="input">
        <h3>Edit User Account</h3>
        </div>
    </div>
    
    <br>
    <form method="post" enctype="multipart/form-data" role="form">
        <div class="box-body">
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="nama">Username</label>
                        <input type="text" class="form-control" placeholder="Username" name="user" required="required" value="<?php echo $user?>">
                    </div>
                </div>
                <div class="col-md-2">
                </div>
            </div>
            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                    <label for="pwd">Password</label>
                    <input type="password" class="form-control" placeholder="Password" name="password" required="required">
                    </div>
                </div>
                <div class="col-md-2">
                </div>
            </div>
            <button type="submit" name="tombol" class="btn btn-primary" value="<?php echo $val?>"><a class="navpills" data-toggle="pill" href="#navpills"></a>Save</button>
        </div>
    </form>
    <br>
    <a href="index.php?halaman=useraccount"><i class="fa fa-backward"></i> Kembali ke User Account</a>

<?php 
    }
    function datagulma() {
        require_once __DIR__ . '/gulma_helper.php';
        admin_datagulma();
    }
    function inputgulma() {
        require_once __DIR__ . '/gulma_helper.php';
        admin_inputgulma();
    }
    function editgulma() {
        require_once __DIR__ . '/gulma_helper.php';
        admin_editgulma();
    }
    function datablog() {
        require_once __DIR__ . '/blog_helper.php';
        admin_datablog();
    }
    function inputblog() {
        require_once __DIR__ . '/blog_helper.php';
        admin_inputblog();
    }
    function editblog() {
        require_once __DIR__ . '/blog_helper.php';
        admin_editblog();
    }
    function datagaleri() {
        require_once __DIR__ . '/galeri_helper.php';
        admin_datagaleri();
        return;
    }
    function datagaleri_legacy_unused() {
?>
<?php
    global $link;

    // ==== Cek & tambah kolom tipe, thumb jika belum ada ====
    $col_tipe = mysqli_query($link, "SHOW COLUMNS FROM galeri LIKE 'tipe'");
    if (mysqli_num_rows($col_tipe) === 0) {
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN tipe VARCHAR(20) DEFAULT 'youtube'");
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN thumb TEXT");
        mysqli_query($link, "UPDATE galeri SET tipe='youtube' WHERE tipe IS NULL OR tipe=''");
    }

    // ==== HAPUS VIDEO ====
    if (isset($_GET['p']) && $_GET['p'] === 'hapus' && isset($_GET['pk'])) {
        $pk = (int)$_GET['pk'];
        $qd = mysqli_query($link, "SELECT video, thumb, tipe FROM galeri WHERE id_galeri=$pk");
        if ($rd = mysqli_fetch_assoc($qd)) {
            if ($rd['tipe'] === 'mp4') {
                // Hapus file video fisik
                $vpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rd['video']);
                if (file_exists($vpath)) @unlink($vpath);
                if (!empty($rd['thumb'])) {
                    $tpath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rd['thumb']);
                    if (file_exists($tpath)) @unlink($tpath);
                }
            }
        }
        mysqli_query($link, "DELETE FROM galeri WHERE id_galeri=$pk");
        echo "<script>window.location.replace('index.php?halaman=datagaleri')</script>";
    }
?>
<style>
.badge-yt  { background:#d9534f; color:#fff; padding:2px 8px; border-radius:10px; font-size:11px; }
.badge-mp4 { background:#5cb85c; color:#fff; padding:2px 8px; border-radius:10px; font-size:11px; }
.thumb-cell img, .thumb-cell video { width:80px; height:48px; object-fit:cover; border-radius:4px; }
</style>
<div class="row">
    <div class="col-md-12">
        <h2>Data Galeri Video</h2>
        <a href="index.php?halaman=galeri" class="btn btn-info"><i class="fa fa-plus-circle"></i> TAMBAH VIDEO</a>
    </div>
</div>
<br>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">DAFTAR VIDEO</div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover text-center">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Thumbnail</th>
                                <th>Judul Video</th>
                                <th>Tipe</th>
                                <th>Sumber / Path</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            global $link;
                            $nomor = 1;
                            $q = mysqli_query($link, "SELECT id_galeri, judul, video, tipe, thumb FROM galeri ORDER BY id_galeri DESC");
                            while ($d = mysqli_fetch_assoc($q)) {
                                $tipe  = !empty($d['tipe']) ? $d['tipe'] : 'youtube';
                                $judul = htmlspecialchars($d['judul']);
                                $video = htmlspecialchars($d['video']);
                                $thumb = !empty($d['thumb']) ? $d['thumb'] : '';

                                // Generate thumbnail src
                                if ($tipe === 'youtube') {
                                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $d['video'], $m);
                                    $tsrc = !empty($m[1]) ? "https://img.youtube.com/vi/{$m[1]}/default.jpg" : '';
                                    $badge = '<span class="badge-yt">YouTube</span>';
                                } else {
                                    $tsrc  = !empty($thumb) ? $thumb : '';
                                    $badge = '<span class="badge-mp4">MP4 Lokal</span>';
                                }

                                // Thumbnail cell
                                if ($tipe === 'mp4' && empty($tsrc)) {
                                    $thumbHtml = "<video src=\"../../{$d['video']}\" muted preload=\"metadata\" style=\"width:80px;height:48px;object-fit:cover;border-radius:4px;\"></video>";
                                } elseif (!empty($tsrc)) {
                                    $src = ($tipe === 'mp4') ? "../../$tsrc" : $tsrc;
                                    $thumbHtml = "<img src=\"$src\" style=\"width:80px;height:48px;object-fit:cover;border-radius:4px;\" onerror=\"this.style.display='none'\">";
                                } else {
                                    $thumbHtml = '<span style="color:#999;font-size:11px;">No thumb</span>';
                                }

                                echo "
                                <tr>
                                    <td>$nomor</td>
                                    <td class='thumb-cell'>$thumbHtml</td>
                                    <td style='text-align:left;'>$judul</td>
                                    <td>$badge</td>
                                    <td style='max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;color:#888;'>$video</td>
                                    <td>
                                        <a href='index.php?halaman=galeri&p=edit&pk={$d['id_galeri']}' class='btn btn-success btn-sm'>Edit</a>
                                        <a href='index.php?halaman=datagaleri&p=hapus&pk={$d['id_galeri']}'
                                           class='btn btn-danger btn-sm'
                                           onclick=\"return confirm('Hapus video ini? File MP4 juga akan dihapus jika ada.')\">Hapus</a>
                                    </td>
                                </tr>";
                                $nomor++;
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    }
    function galeri() {
        require_once __DIR__ . '/galeri_helper.php';
        admin_galeri();
        return;
    }
    function galeri_legacy_unused() {
?>
<?php
    global $link;

    // ==== Cek & tambah kolom tipe, thumb jika belum ada ====
    $col_tipe = mysqli_query($link, "SHOW COLUMNS FROM galeri LIKE 'tipe'");
    if (mysqli_num_rows($col_tipe) === 0) {
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN tipe VARCHAR(20) DEFAULT 'youtube'");
        mysqli_query($link, "ALTER TABLE galeri ADD COLUMN thumb TEXT");
        mysqli_query($link, "UPDATE galeri SET tipe='youtube' WHERE tipe IS NULL OR tipe=''");
    }

    $judul = ''; $video_val = ''; $val = 'save';
    $is_edit = false;
    $edit_tipe = 'youtube';

    // ==== PROSES FORM ====
    if (isset($_POST['aksi_galeri'])) {
        $aksi  = $_POST['aksi_galeri'];
        $judul = trim(mysqli_real_escape_string($link, $_POST['judul']));
        $tipe  = $_POST['tipe_video'];

        if ($aksi === 'save') {
            // ---------- SIMPAN BARU ----------
            if ($tipe === 'youtube') {
                $video_url = trim(mysqli_real_escape_string($link, $_POST['youtube_url']));
                mysqli_query($link, "INSERT INTO galeri (judul, video, tipe) VALUES ('$judul','$video_url','youtube')");
                if (mysqli_affected_rows($link) > 0) {
                    echo "<script>window.location.replace('index.php?halaman=datagaleri')</script>";
                } else {
                    echo "<div class='alert alert-danger'>Gagal menyimpan ke database.</div>";
                }
            } else {
                // Upload MP4
                $upload_dir = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'videos' . DIRECTORY_SEPARATOR;
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

                if (!isset($_FILES['video_file']) || $_FILES['video_file']['error'] !== UPLOAD_ERR_OK) {
                    echo "<div class='alert alert-danger'>Error upload: tidak ada file atau file error.</div>";
                } else {
                    $fext = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
                    if (!in_array($fext, ['mp4','webm','ogg'])) {
                        echo "<div class='alert alert-danger'>Format tidak didukung! Gunakan MP4, WebM, atau OGG.</div>";
                    } elseif ($_FILES['video_file']['size'] > 500 * 1024 * 1024) {
                        echo "<div class='alert alert-danger'>File terlalu besar! Maks 500 MB.</div>";
                    } else {
                        $fname   = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['video_file']['name']));
                        $dest    = $upload_dir . $fname;
                        $vpath   = 'videos/' . $fname;

                        if (move_uploaded_file($_FILES['video_file']['tmp_name'], $dest)) {
                            $safe_vpath = mysqli_real_escape_string($link, $vpath);
                            // Thumbnail opsional
                            $safe_thumb = '';
                            if (isset($_FILES['thumb_file']) && $_FILES['thumb_file']['error'] === UPLOAD_ERR_OK) {
                                $text = strtolower(pathinfo($_FILES['thumb_file']['name'], PATHINFO_EXTENSION));
                                if (in_array($text, ['jpg','jpeg','png','webp'])) {
                                    $tname = 'thumb_' . time() . '_' . basename($_FILES['thumb_file']['name']);
                                    $tdest = $upload_dir . $tname;
                                    if (move_uploaded_file($_FILES['thumb_file']['tmp_name'], $tdest)) {
                                        $safe_thumb = mysqli_real_escape_string($link, 'videos/' . $tname);
                                    }
                                }
                            }
                            mysqli_query($link, "INSERT INTO galeri (judul, video, tipe, thumb) VALUES ('$judul','$safe_vpath','mp4','$safe_thumb')");
                            if (mysqli_affected_rows($link) > 0) {
                                echo "<script>window.location.replace('index.php?halaman=datagaleri')</script>";
                            } else {
                                @unlink($dest);
                                echo "<div class='alert alert-danger'>Gagal simpan ke database: " . mysqli_error($link) . "</div>";
                            }
                        } else {
                            echo "<div class='alert alert-danger'>Gagal memindahkan file. Periksa permission folder videos/.</div>";
                        }
                    }
                }
            }
        } elseif ($aksi === 'update') {
            // ---------- UPDATE ----------
            $pk    = (int)$_POST['id_edit'];
            $judul_esc = mysqli_real_escape_string($link, $judul);
            mysqli_query($link, "UPDATE galeri SET judul='$judul_esc' WHERE id_galeri=$pk");
            echo "<script>window.location.replace('index.php?halaman=datagaleri')</script>";
        }
    }

    // ==== MODE EDIT ====
    if (isset($_GET['p']) && $_GET['p'] === 'edit' && isset($_GET['pk'])) {
        $pk      = (int)$_GET['pk'];
        $qe      = mysqli_query($link, "SELECT * FROM galeri WHERE id_galeri=$pk");
        $ed      = mysqli_fetch_assoc($qe);
        $judul     = $ed['judul'];
        $video_val = $ed['video'];
        $edit_tipe = !empty($ed['tipe']) ? $ed['tipe'] : 'youtube';
        $edit_thumb = !empty($ed['thumb']) ? $ed['thumb'] : '';
        $val       = 'update';
        $is_edit   = true;
    }
?>

<style>
/* ---- Tab switch ---- */
.tab-galeri { display:flex; margin-bottom:18px; border:1px solid #ddd; border-radius:6px; overflow:hidden; width:fit-content; }
.tab-galeri .tg-btn { padding:8px 22px; background:#f5f5f5; border:none; font-size:13px; font-weight:600; cursor:pointer; color:#555; transition:all .2s; }
.tab-galeri .tg-btn.active { background:#337ab7; color:#fff; }
/* ---- Drop zone ---- */
.drop-galeri { border:2px dashed #aed6f1; border-radius:8px; padding:28px 20px; text-align:center; background:#f0f8ff; cursor:pointer; position:relative; transition:all .3s; }
.drop-galeri:hover, .drop-galeri.dg-over { border-color:#337ab7; background:#dbeefb; }
.drop-galeri input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
.drop-galeri .dg-icon { font-size:32px; margin-bottom:8px; }
.drop-galeri .dg-title { font-size:14px; font-weight:600; color:#333; }
.drop-galeri .dg-sub   { font-size:12px; color:#888; }
.drop-galeri .dg-fname { font-size:12px; color:#27ae60; margin-top:6px; font-weight:600; }
/* ---- Progress ---- */
.prog-wrap { display:none; margin-top:12px; }
.prog-bg   { background:#e0e0e0; border-radius:100px; height:10px; overflow:hidden; }
.prog-fill { height:100%; background:#337ab7; border-radius:100px; width:0; transition:width .3s; }
.prog-lbl  { font-size:12px; color:#555; text-align:center; margin-top:4px; }
</style>

<div class="row">
    <div class="col-md-12 text-center">
        <h2><?php echo $is_edit ? 'Edit Data Video Galeri' : 'Tambah Video Baru'; ?></h2>
    </div>
</div>
<br>

<form method="post" enctype="multipart/form-data" id="form-galeri-admin">
    <input type="hidden" name="aksi_galeri" value="<?php echo $val; ?>">
    <?php if ($is_edit): ?>
    <input type="hidden" name="id_edit" value="<?php echo (int)$ed['id_galeri']; ?>">
    <?php endif; ?>
    <input type="hidden" name="tipe_video" id="adm_tipe_video" value="<?php echo $is_edit ? $edit_tipe : 'youtube'; ?>">

    <!-- Judul -->
    <div class="form-group">
        <label>Judul Video <span style="color:red">*</span></label>
        <input type="text" class="form-control" name="judul" placeholder="Contoh: Webinar Aquatic Plant Talk 2024"
               value="<?php echo htmlspecialchars($judul); ?>" required>
    </div>

    <?php if (!$is_edit): ?>
    <!-- Tab Switch: hanya tampil saat tambah baru -->
    <div class="form-group">
        <label>Sumber Video</label><br>
        <div class="tab-galeri">
            <button type="button" class="tg-btn active" id="adm-btn-yt"  onclick="admSwitchTab('youtube')">&#128250; Link YouTube</button>
            <button type="button" class="tg-btn"        id="adm-btn-mp4" onclick="admSwitchTab('mp4')">&#127909; Upload MP4</button>
        </div>
    </div>

    <!-- Panel YouTube -->
    <div id="adm-panel-yt">
        <div class="form-group">
            <label>URL YouTube</label>
            <input type="text" class="form-control" name="youtube_url" placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX">
            <p class="help-block">Format: youtube.com/watch?v=... atau youtu.be/...</p>
        </div>
    </div>

    <!-- Panel MP4 -->
    <div id="adm-panel-mp4" style="display:none;">
        <div class="form-group">
            <label>File Video (MP4) <span style="color:red">*</span></label>
            <div class="drop-galeri" id="adm-dz-video">
                <input type="file" name="video_file" id="adm-inp-video" accept=".mp4,.webm,.ogg">
                <div class="dg-icon">&#127909;</div>
                <div class="dg-title">Klik atau drag &amp; drop file video ke sini</div>
                <div class="dg-sub">Format: MP4, WebM, OGG &mdash; Maks. 500 MB</div>
                <div class="dg-fname" id="adm-vfname"></div>
            </div>
            <div class="prog-wrap" id="adm-prog-wrap">
                <div class="prog-bg"><div class="prog-fill" id="adm-prog-fill"></div></div>
                <div class="prog-lbl" id="adm-prog-lbl">Mengupload...</div>
            </div>
        </div>
        <div class="form-group">
            <label>Thumbnail / Cover (Opsional)</label>
            <div class="drop-galeri" id="adm-dz-thumb">
                <input type="file" name="thumb_file" id="adm-inp-thumb" accept=".jpg,.jpeg,.png,.webp">
                <div class="dg-icon">&#128444;</div>
                <div class="dg-title">Upload gambar cover (opsional)</div>
                <div class="dg-sub">Format: JPG, PNG, WebP</div>
                <div class="dg-fname" id="adm-tfname"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <button type="submit" name="simpan" class="btn btn-primary" id="adm-submit-btn">
        <i class="fa fa-save"></i> <?php echo $is_edit ? 'Simpan Perubahan' : 'Simpan Video'; ?>
    </button>
    &nbsp;
    <a href="index.php?halaman=datagaleri" class="btn btn-default">
        <i class="fa fa-backward"></i> Kembali
    </a>
</form>

<script>
// Tab switch
function admSwitchTab(tipe) {
    document.getElementById('adm_tipe_video').value = tipe;
    if (tipe === 'youtube') {
        document.getElementById('adm-panel-yt').style.display  = 'block';
        document.getElementById('adm-panel-mp4').style.display = 'none';
        document.getElementById('adm-btn-yt').classList.add('active');
        document.getElementById('adm-btn-mp4').classList.remove('active');
    } else {
        document.getElementById('adm-panel-yt').style.display  = 'none';
        document.getElementById('adm-panel-mp4').style.display = 'block';
        document.getElementById('adm-btn-yt').classList.remove('active');
        document.getElementById('adm-btn-mp4').classList.add('active');
    }
}

// Drop zone
function admDropZone(zoneId, inputId, labelId) {
    var zone  = document.getElementById(zoneId);
    var input = document.getElementById(inputId);
    var label = document.getElementById(labelId);
    if (!zone || !input) return;
    input.addEventListener('change', function() {
        if (this.files[0]) {
            var mb = (this.files[0].size/(1024*1024)).toFixed(1);
            label.textContent = '\u2705 ' + this.files[0].name + ' (' + mb + ' MB)';
        }
    });
    zone.addEventListener('dragover', function(e){ e.preventDefault(); zone.classList.add('dg-over'); });
    zone.addEventListener('dragleave', function(){ zone.classList.remove('dg-over'); });
    zone.addEventListener('drop', function(e){
        e.preventDefault(); zone.classList.remove('dg-over');
        if (e.dataTransfer.files[0]) {
            input.files = e.dataTransfer.files;
            var mb = (e.dataTransfer.files[0].size/(1024*1024)).toFixed(1);
            label.textContent = '\u2705 ' + e.dataTransfer.files[0].name + ' (' + mb + ' MB)';
        }
    });
}
admDropZone('adm-dz-video','adm-inp-video','adm-vfname');
admDropZone('adm-dz-thumb','adm-inp-thumb','adm-tfname');

// AJAX upload dengan progress bar (hanya untuk MP4)
var admForm = document.getElementById('form-galeri-admin');
if (admForm) {
    admForm.addEventListener('submit', function(e) {
        var tipe = document.getElementById('adm_tipe_video').value;
        if (tipe !== 'mp4') return; // YouTube → submit biasa
        e.preventDefault();
        var progWrap = document.getElementById('adm-prog-wrap');
        var progFill = document.getElementById('adm-prog-fill');
        var progLbl  = document.getElementById('adm-prog-lbl');
        var btn      = document.getElementById('adm-submit-btn');
        progWrap.style.display = 'block';
        btn.disabled = true; btn.textContent = 'Mengupload...';
        var fd  = new FormData(admForm);
        var xhr = new XMLHttpRequest();
        xhr.upload.addEventListener('progress', function(ev) {
            if (ev.lengthComputable) {
                var pct = Math.round(ev.loaded/ev.total*100);
                progFill.style.width = pct + '%';
                var ldMB = (ev.loaded/(1024*1024)).toFixed(1);
                var ttMB = (ev.total/(1024*1024)).toFixed(1);
                progLbl.textContent = 'Mengupload ' + pct + '% (' + ldMB + ' MB / ' + ttMB + ' MB)';
            }
        });
        xhr.addEventListener('load', function() {
            progFill.style.width = '100%';
            progLbl.textContent  = '\u2705 Upload selesai! Memuat ulang...';
            setTimeout(function(){ window.location.href='index.php?halaman=datagaleri'; }, 1200);
        });
        xhr.addEventListener('error', function() {
            progLbl.textContent = '\u274C Koneksi gagal.';
            btn.disabled = false; btn.textContent = 'Simpan Video';
        });
        xhr.open('POST', 'index.php?halaman=galeri');
        xhr.send(fd);
    });
}
</script>

<?php
    } 
    function cetakkk(){
?>
 <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        #pagination {
            display: flex;
            justify-content: flex-end;
            list-style: none;
            padding-right: 30px;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        #pagination button {
            padding: 5px 10px;
            text-decoration: none;
            color: #428bca;
            border: 1px solid #428bca;
            border-radius: 3px;
            cursor: pointer;
            margin: 0 5px;
        }

        #pagination button.active,
        #pagination button:hover {
            background-color: #428bca;
            color: #fff;
            border-color: #428bca;
        }
    </style>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Cetak QR Code Tanaman Dunia
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <form id="formCetakQR" action="jajal2.php" method="post">
                            <table class="table table-striped table-bordered table-hover text-center" id="cetak">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">NO</th>
                                        <th style="width:120px;">SELECT</th>
                                        <th>NAMA TANAMAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php   
                                     
                                    global $link;
                                    $nomor=1;
                                            if(!ISSET($_POST['cari'])) {
                                            $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia ORDER BY id_dunia ASC  "); 
                                            while($d=mysqli_fetch_row($q)) {?>
                                    <tr>
                                        <td><?php echo "$nomor"; ?></td>
                                        <td>
                                            <input type="checkbox" name="pilihan2[]" value="<?php echo $d['0']; ?>" style="width:16px; height:16px; cursor:pointer;">
                                        </td>
                                        <td>
                                            <?php echo$d['1'];?>
                                        </td>
                                    </tr>

                                       <?php 
                                       $nomor++;
                                   } }?>

                                       <?php   
                                       global $link;
                                        $nomor=1;
                                            if(ISSET($_POST['cari'])) {
                                                  $search=$_POST['search'];
                                            $q=mysqli_query($link,"SELECT id_dunia,commoname,kingdom,ordo,family,genus,species,foto FROM dunia WHERE commoname LIKE '%$search%'"); 
                                            while($d=mysqli_fetch_row($q)) {?>
                                    <tr>
                                        <td><?php echo "$nomor"; ?></td>
                                        <td>
                                            <input type="checkbox" name="pilihan2[]" value="<?php echo $d['0']; ?>" style="width:16px; height:16px; cursor:pointer;">
                                        </td>
                                        <td>
                                            <?php echo$d['1'];?>
                                        </td>
                                    </tr>
                                              
                                       <?php 
                                       $nomor++;

                                   } }?>

                                </tbody>
                            </table>
                    </form>
                    </div>
                    
                </div>
                <div class="cetak-footer-bar">
                    <button type="submit" form="formCetakQR" class="btn btn-primary" value="kirim">PRINT</button>
                    <div id="pagination"></div>
                </div>
            </div>

            <!--End Advanced Tables -->
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const itemsPerPage = 10; // Ubah sesuai kebutuhan Anda
            const table = document.getElementById('cetak');
            const tbody = table.querySelector('tbody');
            const totalItems = tbody.querySelectorAll('tr').length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            let currentPage = 1;

            function showPage(page) {
                const startIndex = (page - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const rows = tbody.querySelectorAll('tr');

                rows.forEach(function(row, index) {
                    if (index >= startIndex && index < endIndex) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            function createPaginationButtons() {
                const paginationDiv = document.getElementById('pagination');
                const prevButton = document.createElement('button');
                prevButton.textContent = '«';
                prevButton.addEventListener('click', function() {
                    if (currentPage > 1) {
                        currentPage--;
                        showPage(currentPage);
                        updatePaginationButtons();
                    }
                });
                paginationDiv.appendChild(prevButton);

                const startPage = currentPage > 3 ? currentPage - 2 : 1;
                const endPage = Math.min(startPage + 4, totalPages);

                for (let i = startPage; i <= endPage; i++) {
                    const button = document.createElement('button');
                    button.textContent = i;
                    button.addEventListener('click', function() {
                        currentPage = i;
                        showPage(currentPage);
                        updatePaginationButtons();
                    });
                    paginationDiv.appendChild(button);
                }

                const nextButton = document.createElement('button');
                nextButton.textContent = '»';
                nextButton.addEventListener('click', function() {
                    if (currentPage < totalPages) {
                        currentPage++;
                        showPage(currentPage);
                        updatePaginationButtons();
                    }
                });
                paginationDiv.appendChild(nextButton);
            }

            function updatePaginationButtons() {
                const paginationDiv = document.getElementById('pagination');
                paginationDiv.innerHTML = ''; // Hapus tombol-tombol pagination yang ada

                createPaginationButtons(); // Buat ulang tombol pagination sesuai dengan halaman saat ini
            }

            createPaginationButtons();
            showPage(currentPage);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            const tbody = document.querySelector('tbody');
            let initialOrder = [];
            
            // Simpan urutan awal baris
            tbody.querySelectorAll('tr').forEach(function(row) {
                initialOrder.push(row);
            });

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        // Geser baris ke atas jika checkbox dipilih
                        const row = this.closest('tr');
                        tbody.insertBefore(row, tbody.firstChild);
                    } else {
                        // Kembalikan baris ke urutan awal jika checkbox dibatalkan
                        const index = initialOrder.indexOf(this.closest('tr'));
                        if (index !== -1) {
                            tbody.insertBefore(initialOrder[index], tbody.childNodes[index]);
                        }
                    }
                });
            });
        });
    </script>

<?php }
    function cetakk(){
?>
 <style>
        * {
            box-sizing: border-box;
        }

        /* Style the search field */
        form.example input[type=text] {
            padding: 10px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            background: #f1f1f1;
        }

        /* Style the submit button */
        form.example button {
            float: left;
            padding: 10px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none; /* Prevent double borders */
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        /* Clear floats */
        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
        #pagination {
            display: flex;
            justify-content: flex-end;
            list-style: none;
            padding-right: 30px;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        #pagination button {
            padding: 5px 10px;
            text-decoration: none;
            color: #428bca;
            border: 1px solid #428bca;
            border-radius: 3px;
            cursor: pointer;
            margin: 0 5px;
        }

        #pagination button.active,
        #pagination button:hover {
            background-color: #428bca;
            color: #fff;
            border-color: #428bca;
        }
    </style>
    <div class="row">
        <div class="col-md-12">
            <!-- Advanced Tables -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    Cetak QR Code Tanaman Sulawesi
                </div>
                <div class="panel-body">
                    <form action="" method="post" class="example">
                        <input type="text" placeholder="Search.." name="search" autofocus autocomplete="off">
                        <button type="submit" name="cari" value="cari"><i class="fa fa-search"></i></button>
                    </form>
                    <br>
                    <div class="table-responsive">
                        <form id="formCetakQR" action="jajal1.php" method="post">
                            <table class="table table-striped table-bordered table-hover text-center" id="cetak">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">NO</th>
                                        <th style="width:120px;">SELECT</th>
                                        <th>NAMA TANAMAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php   
                                     
                                    global $link;
                                    $nomor=1;
                                            if(!ISSET($_POST['cari'])) {
                                            $q=mysqli_query($link,"SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi ORDER BY id_sulawesi ASC  "); 
                                            while($d=mysqli_fetch_row($q)) {?>
                                    <tr>
                                        <td><?php echo "$nomor"; ?></td>
                                        <td>
                                            <input type="checkbox" name="pilihan1[]" value="<?php echo $d['0']; ?>" style="width:16px; height:16px; cursor:pointer;">
                                        </td>
                                        <td>
                                            <?php echo$d['2'];?>
                                        </td>
                                    </tr>

                                       <?php 
                                       $nomor++;
                                   } }?>

                                       <?php   
                                       global $link;
                                        $nomor=1;
                                            if(ISSET($_POST['cari'])) {
                                                  $search=$_POST['search'];
                                            $q=mysqli_query($link,"SELECT id_sulawesi,no_kol,jenis,suku,foto_sulawesi FROM data_sulawesi WHERE jenis LIKE '%$search%'"); 
                                            while($d=mysqli_fetch_row($q)) {?>
                                    <tr>
                                        <td><?php echo "$nomor"; ?></td>
                                        <td>
                                            <input type="checkbox" name="pilihan1[]" value="<?php echo $d['0']; ?>" style="width:16px; height:16px; cursor:pointer;">
                                        </td>
                                        <td>
                                            <?php echo$d['2'];?>
                                        </td>
                                    </tr>
                                              
                                       <?php 
                                       $nomor++;

                                   } }?>

                                </tbody>
                            </table>
                    </form>
                    </div>
                    
                </div>
                <div class="cetak-footer-bar">
                    <button type="submit" form="formCetakQR" class="btn btn-primary" value="kirim">PRINT</button>
                    <div id="pagination"></div>
                </div>
            </div>

            <!--End Advanced Tables -->
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const itemsPerPage = 10; // Ubah sesuai kebutuhan Anda
            const table = document.getElementById('cetak');
            const tbody = table.querySelector('tbody');
            const totalItems = tbody.querySelectorAll('tr').length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            let currentPage = 1;

            function showPage(page) {
                const startIndex = (page - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const rows = tbody.querySelectorAll('tr');

                rows.forEach(function(row, index) {
                    if (index >= startIndex && index < endIndex) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            function createPaginationButtons() {
                const paginationDiv = document.getElementById('pagination');
                const prevButton = document.createElement('button');
                prevButton.textContent = '«';
                prevButton.addEventListener('click', function() {
                    if (currentPage > 1) {
                        currentPage--;
                        showPage(currentPage);
                        updatePaginationButtons();
                    }
                });
                paginationDiv.appendChild(prevButton);

                const startPage = currentPage > 3 ? currentPage - 2 : 1;
                const endPage = Math.min(startPage + 4, totalPages);

                for (let i = startPage; i <= endPage; i++) {
                    const button = document.createElement('button');
                    button.textContent = i;
                    button.addEventListener('click', function() {
                        currentPage = i;
                        showPage(currentPage);
                        updatePaginationButtons();
                    });
                    paginationDiv.appendChild(button);
                }

                const nextButton = document.createElement('button');
                nextButton.textContent = '»';
                nextButton.addEventListener('click', function() {
                    if (currentPage < totalPages) {
                        currentPage++;
                        showPage(currentPage);
                        updatePaginationButtons();
                    }
                });
                paginationDiv.appendChild(nextButton);
            }

            function updatePaginationButtons() {
                const paginationDiv = document.getElementById('pagination');
                paginationDiv.innerHTML = ''; // Hapus tombol-tombol pagination yang ada

                createPaginationButtons(); // Buat ulang tombol pagination sesuai dengan halaman saat ini
            }

            createPaginationButtons();
            showPage(currentPage);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            const tbody = document.querySelector('tbody');
            let initialOrder = [];
            
            // Simpan urutan awal baris
            tbody.querySelectorAll('tr').forEach(function(row) {
                initialOrder.push(row);
            });

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        // Geser baris ke atas jika checkbox dipilih
                        const row = this.closest('tr');
                        tbody.insertBefore(row, tbody.firstChild);
                    } else {
                        // Kembalikan baris ke urutan awal jika checkbox dibatalkan
                        const index = initialOrder.indexOf(this.closest('tr'));
                        if (index !== -1) {
                            tbody.insertBefore(initialOrder[index], tbody.childNodes[index]);
                        }
                    }
                });
            });
        });
    </script>

<?php }

// =========================================================================
// FITUR KELOLA DATA MEMBER HERBAQUATIC INDONESIA
// =========================================================================

function datamember() {
    global $link;

    // Handle Aksi Hapus
    if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        mysqli_query($link, "DELETE FROM `member` WHERE id_member='$id'");

        // Susun dan urutkan kembali nomor urut semua member yang tersisa agar berurutan (1, 2, 3, ...)
        $qReorder = mysqli_query($link, "SELECT id_member FROM `member` ORDER BY CAST(nomor_urut AS UNSIGNED) ASC, id_member ASC");
        if ($qReorder) {
            $urutBaru = 1;
            while ($rowMember = mysqli_fetch_assoc($qReorder)) {
                $targetId = intval($rowMember['id_member']);
                mysqli_query($link, "UPDATE `member` SET nomor_urut='$urutBaru' WHERE id_member='$targetId'");
                $urutBaru++;
            }
        }

        echo "<script>window.location.replace('index.php?halaman=datamember');</script>";
        exit;
    }

    // Handle Aksi Rapikan Urutan Nomor
    if (isset($_GET['aksi']) && $_GET['aksi'] == 'rapikan') {
        $qReorder = mysqli_query($link, "SELECT id_member FROM `member` ORDER BY CAST(nomor_urut AS UNSIGNED) ASC, id_member ASC");
        if ($qReorder) {
            $urutBaru = 1;
            while ($rowMember = mysqli_fetch_assoc($qReorder)) {
                $targetId = intval($rowMember['id_member']);
                mysqli_query($link, "UPDATE `member` SET nomor_urut='$urutBaru' WHERE id_member='$targetId'");
                $urutBaru++;
            }
        }
        echo "<script>alert('Urutan nomor member berhasil dirapikan kembali dari nomor 1!'); window.location.replace('index.php?halaman=datamember');</script>";
        exit;
    }

    // AUTO-SINKRONISASI: Setiap kali halaman Data Member dibuka/di-refresh, otomatis cek dan rapikan jika ada nomor yang melompat
    $qCheck = mysqli_query($link, "SELECT id_member, nomor_urut FROM `member` ORDER BY CAST(nomor_urut AS UNSIGNED) ASC, id_member ASC");
    if ($qCheck) {
        $expectedNo = 1;
        $needFix = false;
        $fixList = [];
        while ($rowCheck = mysqli_fetch_assoc($qCheck)) {
            if (intval($rowCheck['nomor_urut']) !== $expectedNo) {
                $needFix = true;
            }
            $fixList[] = [
                'id' => intval($rowCheck['id_member']),
                'no' => $expectedNo
            ];
            $expectedNo++;
        }
        if ($needFix) {
            foreach ($fixList as $item) {
                mysqli_query($link, "UPDATE `member` SET nomor_urut='{$item['no']}' WHERE id_member='{$item['id']}'");
            }
        }
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>DATA MEMBER HERBAQUATIC INDONESIA</h2>
            <h5>Kelola daftar dewan peneliti, akademisi, dan kontributor yang tampil di portal utama.</h5>
        </div>
    </div>
    <hr />

    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-12">
            <a href="index.php?halaman=inputmember" class="btn btn-primary">
                <i class="fa fa-plus"></i> Tambah Member Baru
            </a>
            <a href="index.php?halaman=datamember&aksi=rapikan" class="btn btn-warning" onclick="return confirm('Apakah Anda yakin ingin merapikan ulang urutan nomor seluruh member dari nomor 1?');" title="Susun ulang urutan nomor agar berurutan">
                <i class="fa fa-sort-numeric-asc"></i> Rapikan Urutan Nomor
            </a>
            <a href="index.php?halaman=datamember" class="btn btn-default">
                <i class="fa fa-refresh"></i> Refresh
            </a>
            <a href="../../#peneliti" target="_blank" rel="noopener" class="btn btn-default">
                <i class="fa fa-external-link"></i> Lihat di Website
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Daftar Anggota / Peneliti Terdaftar
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="tableMember">
                            <thead>
                                <tr style="background-color: #f5f5f5;">
                                    <th style="width: 60px; text-align: center;">No</th>
                                    <th>Nama Lengkap & Gelar</th>
                                    <th>Afiliasi / Lembaga</th>
                                    <th>Bidang Keahlian / Kontribusi</th>
                                    <th style="width: 140px; text-align: center;">Badge Peran</th>
                                    <th style="width: 90px; text-align: center;">Lebar</th>
                                    <th style="width: 150px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $q = mysqli_query($link, "SELECT * FROM `member` ORDER BY CAST(nomor_urut AS UNSIGNED) ASC, id_member ASC");
                                if ($q && mysqli_num_rows($q) > 0) {
                                    $noTampil = 1;
                                    while ($r = mysqli_fetch_assoc($q)) {
                                        $nomorBadge = !empty($r['nomor_urut']) ? $r['nomor_urut'] : $noTampil;
                            ?>
                                <tr>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <span class="badge" style="background-color: #337ab7;"><?php echo htmlspecialchars($nomorBadge); ?></span>
                                    </td>
                                    <td style="vertical-align: middle;">
                                        <strong><?php echo htmlspecialchars($r['nama']); ?></strong>
                                    </td>
                                    <td style="vertical-align: middle;"><?php echo htmlspecialchars($r['afiliasi']); ?></td>
                                    <td style="vertical-align: middle;"><?php echo htmlspecialchars($r['keahlian']); ?></td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <?php if (!empty($r['badge'])): ?>
                                            <span class="label <?php echo $r['badge_style'] == 'developer' ? 'label-warning' : ($r['badge_style'] == 'initiator' ? 'label-success' : 'label-info'); ?>">
                                                <?php echo htmlspecialchars($r['badge']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <?php echo $r['col_span'] == 2 ? '<span class="label label-primary">2 Kolom</span>' : '<span class="label label-default">1 Kolom</span>'; ?>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <a href="index.php?halaman=editmember&id=<?php echo $r['id_member']; ?>" class="btn btn-info btn-xs" title="Edit Member">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="index.php?halaman=datamember&aksi=hapus&id=<?php echo $r['id_member']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data <?php echo addslashes($r['nama']); ?>?');" class="btn btn-danger btn-xs" title="Hapus Member">
                                            <i class="fa fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada data member. Silakan klik Tambah Member Baru.</td></tr>";
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
}

function inputmember() {
    global $link;

    if (isset($_POST['simpan'])) {
        $no       = intval($_POST['nomor_urut'] ?? 1);
        $nama     = trim($_POST['nama'] ?? '');
        $afiliasi = trim($_POST['afiliasi'] ?? '');
        $keahlian = trim($_POST['keahlian'] ?? '');
        $badge    = trim($_POST['badge'] ?? '');
        $style    = trim($_POST['badge_style'] ?? 'default');
        $colspan  = intval($_POST['col_span'] ?? 1);

        if (!empty($nama) && !empty($afiliasi)) {
            $stmt = mysqli_prepare($link, "INSERT INTO `member` (`nomor_urut`, `nama`, `afiliasi`, `keahlian`, `badge`, `badge_style`, `col_span`) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $badgeVal = !empty($badge) ? $badge : null;
            mysqli_stmt_bind_param($stmt, "isssssi", $no, $nama, $afiliasi, $keahlian, $badgeVal, $style, $colspan);
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Member baru berhasil ditambahkan!'); window.location.replace('index.php?halaman=datamember');</script>";
                exit;
            } else {
                echo "<div class='alert alert-danger'>Gagal menyimpan: " . htmlspecialchars(mysqli_error($link)) . "</div>";
            }
        } else {
            echo "<div class='alert alert-warning'>Nama dan Afiliasi wajib diisi!</div>";
        }
    }

    // Hitung nomor urut berikutnya
    $nextNo = 1;
    $qMax = mysqli_query($link, "SELECT MAX(nomor_urut) AS max_no FROM `member`");
    if ($qMax && $rMax = mysqli_fetch_assoc($qMax)) {
        $nextNo = intval($rMax['max_no']) + 1;
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>TAMBAH MEMBER BARU</h2>
            <h5>Tambahkan dewan peneliti atau kontributor baru ke direktori Herbaquatic.</h5>
        </div>
    </div>
    <hr />

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">Formulir Tambah Anggota</div>
                <div class="panel-body">
                    <form method="post" action="">
                        <div class="form-group">
                            <label>Nomor Urut Tampil <span class="text-danger">*</span></label>
                            <input type="number" name="nomor_urut" class="form-control" value="<?php echo $nextNo; ?>" required style="max-width: 150px;">
                            <p class="help-block">Nomor urut lingkaran yang muncul pada kartu di halaman portal.</p>
                        </div>

                        <div class="form-group">
                            <label>Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Dr. Ir. Budi Santoso, M.Sc." required>
                        </div>

                        <div class="form-group">
                            <label>Afiliasi / Lembaga / Perguruan Tinggi <span class="text-danger">*</span></label>
                            <textarea name="afiliasi" class="form-control" rows="2" placeholder="Contoh: Peneliti — Badan Riset dan Inovasi Nasional (BRIN)" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Bidang Keahlian / Spesialisasi / Peran <span class="text-danger">*</span></label>
                            <input type="text" name="keahlian" class="form-control" placeholder="Contoh: Biosistematika & Taksonomi Molekuler" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Badge Peranan (Opsional)</label>
                                    <input type="text" name="badge" class="form-control" placeholder="Contoh: Inisiator / Pengembang Web">
                                    <p class="help-block">Kosongkan jika tidak ada badge khusus.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Warna / Gaya Badge</label>
                                    <select name="badge_style" class="form-control">
                                        <option value="default">Abu-abu (Default)</option>
                                        <option value="initiator">Hijau Hutan (Inisiator Utama)</option>
                                        <option value="initiator-alt">Hijau Sage (Inisiator Pendamping)</option>
                                        <option value="developer">Oranye Terracotta (Pengembang Web)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Lebar Kartu di Halaman Web</label>
                            <select name="col_span" class="form-control" style="max-width: 250px;">
                                <option value="1">1 Kolom (Standar)</option>
                                <option value="2">2 Kolom (Melebar - Cocok untuk tim 2 orang)</option>
                            </select>
                        </div>

                        <hr />
                        <button type="submit" name="simpan" value="1" class="btn btn-success">
                            <i class="fa fa-save"></i> Simpan Member Baru
                        </button>
                        <a href="index.php?halaman=datamember" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Batal / Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php
}

function editmember() {
    global $link;

    $id = intval($_GET['id'] ?? 0);
    $q = mysqli_query($link, "SELECT * FROM `member` WHERE id_member='$id'");
    if (!$q || mysqli_num_rows($q) == 0) {
        echo "<div class='alert alert-danger'>Data member tidak ditemukan!</div>";
        echo "<a href='index.php?halaman=datamember' class='btn btn-default'>Kembali ke Daftar Member</a>";
        return;
    }
    $d = mysqli_fetch_assoc($q);

    if (isset($_POST['update'])) {
        $no       = intval($_POST['nomor_urut'] ?? 1);
        $nama     = trim($_POST['nama'] ?? '');
        $afiliasi = trim($_POST['afiliasi'] ?? '');
        $keahlian = trim($_POST['keahlian'] ?? '');
        $badge    = trim($_POST['badge'] ?? '');
        $style    = trim($_POST['badge_style'] ?? 'default');
        $colspan  = intval($_POST['col_span'] ?? 1);

        if (!empty($nama) && !empty($afiliasi)) {
            $stmt = mysqli_prepare($link, "UPDATE `member` SET `nomor_urut`=?, `nama`=?, `afiliasi`=?, `keahlian`=?, `badge`=?, `badge_style`=?, `col_span`=? WHERE `id_member`=?");
            $badgeVal = !empty($badge) ? $badge : null;
            mysqli_stmt_bind_param($stmt, "isssssii", $no, $nama, $afiliasi, $keahlian, $badgeVal, $style, $colspan, $id);
            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Data member berhasil diperbarui!'); window.location.replace('index.php?halaman=datamember');</script>";
                exit;
            } else {
                echo "<div class='alert alert-danger'>Gagal memperbarui: " . htmlspecialchars(mysqli_error($link)) . "</div>";
            }
        } else {
            echo "<div class='alert alert-warning'>Nama dan Afiliasi wajib diisi!</div>";
        }
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>EDIT DATA MEMBER</h2>
            <h5>Perbarui informasi peneliti atau kontributor Herbaquatic.</h5>
        </div>
    </div>
    <hr />

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">Formulir Edit Anggota: <strong><?php echo htmlspecialchars($d['nama']); ?></strong></div>
                <div class="panel-body">
                    <form method="post" action="">
                        <div class="form-group">
                            <label>Nomor Urut Tampil <span class="text-danger">*</span></label>
                            <input type="number" name="nomor_urut" class="form-control" value="<?php echo htmlspecialchars($d['nomor_urut']); ?>" required style="max-width: 150px;">
                        </div>

                        <div class="form-group">
                            <label>Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($d['nama']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Afiliasi / Lembaga / Perguruan Tinggi <span class="text-danger">*</span></label>
                            <textarea name="afiliasi" class="form-control" rows="2" required><?php echo htmlspecialchars($d['afiliasi']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Bidang Keahlian / Spesialisasi / Peran <span class="text-danger">*</span></label>
                            <input type="text" name="keahlian" class="form-control" value="<?php echo htmlspecialchars($d['keahlian']); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Badge Peranan (Opsional)</label>
                                    <input type="text" name="badge" class="form-control" value="<?php echo htmlspecialchars($d['badge'] ?? ''); ?>" placeholder="Contoh: Inisiator / Pengembang Web">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Warna / Gaya Badge</label>
                                    <select name="badge_style" class="form-control">
                                        <option value="default" <?php echo ($d['badge_style'] == 'default' || empty($d['badge_style'])) ? 'selected' : ''; ?>>Abu-abu (Default)</option>
                                        <option value="initiator" <?php echo ($d['badge_style'] == 'initiator') ? 'selected' : ''; ?>>Hijau Hutan (Inisiator Utama)</option>
                                        <option value="initiator-alt" <?php echo ($d['badge_style'] == 'initiator-alt') ? 'selected' : ''; ?>>Hijau Sage (Inisiator Pendamping)</option>
                                        <option value="developer" <?php echo ($d['badge_style'] == 'developer') ? 'selected' : ''; ?>>Oranye Terracotta (Pengembang Web)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Lebar Kartu di Halaman Web</label>
                            <select name="col_span" class="form-control" style="max-width: 250px;">
                                <option value="1" <?php echo ($d['col_span'] == 1) ? 'selected' : ''; ?>>1 Kolom (Standar)</option>
                                <option value="2" <?php echo ($d['col_span'] == 2) ? 'selected' : ''; ?>>2 Kolom (Melebar - Cocok untuk tim 2 orang)</option>
                            </select>
                        </div>

                        <hr />
                        <button type="submit" name="update" value="1" class="btn btn-success">
                            <i class="fa fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="index.php?halaman=datamember" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Batal / Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php
}

// =========================================================================
// FITUR KELOLA BERANDA (HERO NARRATIVE & SLIDER FOTO)
// =========================================================================

function kelolaberanda() {
    global $link;

    // 1. Pastikan tabel `beranda` dan `hero_slides` tersedia
    mysqli_query($link, "CREATE TABLE IF NOT EXISTS `beranda` (
        `id` INT(11) NOT NULL PRIMARY KEY,
        `badge_text` VARCHAR(255) DEFAULT 'REPOSITORI TUMBUHAN INDONESIA',
        `hero_title` VARCHAR(255) DEFAULT 'Tropical Inland Water',
        `hero_lead` TEXT,
        `btn1_text` VARCHAR(100) DEFAULT 'Jelajahi Database Spesies',
        `btn1_url` VARCHAR(255) DEFAULT '#database-spesies',
        `btn2_text` VARCHAR(100) DEFAULT 'Unduh Publikasi Riset',
        `btn2_url` VARCHAR(255) DEFAULT '#galeri'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    mysqli_query($link, "CREATE TABLE IF NOT EXISTS `hero_slides` (
        `id_slide` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `nomor_urut` INT(11) DEFAULT 1,
        `gambar` VARCHAR(255) NOT NULL,
        `tag` VARCHAR(100) DEFAULT '',
        `judul` VARCHAR(255) DEFAULT '',
        `deskripsi` VARCHAR(255) DEFAULT ''
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Inisialisasi default row jika tabel `beranda` kosong
    $checkB = mysqli_query($link, "SELECT id FROM `beranda` WHERE id=1");
    if (!$checkB || mysqli_num_rows($checkB) == 0) {
        mysqli_query($link, "INSERT INTO `beranda` (`id`, `badge_text`, `hero_title`, `hero_lead`, `btn1_text`, `btn1_url`, `btn2_text`, `btn2_url`) VALUES (
            1,
            'REPOSITORI TUMBUHAN INDONESIA',
            'Tropical Inland Water',
            'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
            'Jelajahi Database Spesies',
            '#database-spesies',
            'Unduh Publikasi Riset',
            '#galeri'
        )");
    }

    // Inisialisasi default slide jika tabel `hero_slides` kosong
    $checkS = mysqli_query($link, "SELECT id_slide FROM `hero_slides`");
    if (!$checkS || mysqli_num_rows($checkS) == 0) {
        mysqli_query($link, "INSERT INTO `hero_slides` (`nomor_urut`, `gambar`, `tag`, `judul`, `deskripsi`) VALUES
            (1, 'hero-slide-1.jpg', 'HABITAT RIPARIAN ALAMI', 'Air Terjun Mata Buntu', 'Luwu Timur, Sulawesi Selatan.'),
            (2, 'laut.jpg', 'EKOSISTEM PESISIR & LAUT', 'Danau Oemasapoka', 'Rote Ndao, Nusa Tenggara Timur (NTT)'),
            (3, 'laut2.jpg', 'BIODIVERSITAS TERUMBU & LAMUN', 'Danau Oemasapoka', 'Rote Ndao, Nusa Tenggara Timur (NTT)')");
    }

    // Handle Simpan Teks Beranda
    if (isset($_POST['simpan_teks'])) {
        $badge    = trim($_POST['badge_text'] ?? '');
        $title    = trim($_POST['hero_title'] ?? '');
        $lead     = trim($_POST['hero_lead'] ?? '');
        $b1_text  = trim($_POST['btn1_text'] ?? '');
        $b1_url   = trim($_POST['btn1_url'] ?? '');
        $b2_text  = trim($_POST['btn2_text'] ?? '');
        $b2_url   = trim($_POST['btn2_url'] ?? '');

        $stmt = mysqli_prepare($link, "UPDATE `beranda` SET `badge_text`=?, `hero_title`=?, `hero_lead`=?, `btn1_text`=?, `btn1_url`=?, `btn2_text`=?, `btn2_url`=? WHERE `id`=1");
        mysqli_stmt_bind_param($stmt, "sssssss", $badge, $title, $lead, $b1_text, $b1_url, $b2_text, $b2_url);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Teks Beranda berhasil disimpan!'); window.location.replace('index.php?halaman=beranda');</script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Gagal menyimpan: " . htmlspecialchars(mysqli_error($link)) . "</div>";
        }
    }

    // Handle Hapus Slide Foto
    if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus_slide' && isset($_GET['id'])) {
        $idSlide = intval($_GET['id']);
        mysqli_query($link, "DELETE FROM `hero_slides` WHERE id_slide='$idSlide'");

        // Susun kembali urutan slide
        $qReorder = mysqli_query($link, "SELECT id_slide FROM `hero_slides` ORDER BY nomor_urut ASC, id_slide ASC");
        if ($qReorder) {
            $urutBaru = 1;
            while ($rSlide = mysqli_fetch_assoc($qReorder)) {
                $targetId = intval($rSlide['id_slide']);
                mysqli_query($link, "UPDATE `hero_slides` SET nomor_urut='$urutBaru' WHERE id_slide='$targetId'");
                $urutBaru++;
            }
        }
        echo "<script>alert('Slide foto berhasil dihapus!'); window.location.replace('index.php?halaman=beranda');</script>";
        exit;
    }

    // Ambil data beranda saat ini
    $qBeranda = mysqli_query($link, "SELECT * FROM `beranda` WHERE id=1");
    $beranda = mysqli_fetch_assoc($qBeranda);
?>
    <div class="row">
        <div class="col-md-12">
            <h2>KELOLA BERANDA & HERO SECTION</h2>
            <h5>Sesuaikan teks pengantar, badge, tombol aksi, serta slider foto beranda tanpa perlu mengedit kode sumber.</h5>
            <div style="margin-top: 12px;">
                <a href="../../#beranda" target="_blank" rel="noopener" class="btn btn-default">
                    <i class="fa fa-external-link"></i> Lihat di Website
                </a>
            </div>
        </div>
    </div>
    <hr />

    <div class="row">
        <!-- Kolom Kiri: Form Teks Beranda -->
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <i class="fa fa-edit"></i> Pengaturan Teks Utama (Hero Narrative)
                </div>
                <div class="panel-body">
                    <form method="post" action="">
                        <div class="form-group">
                            <label>Badge Label Atas</label>
                            <input type="text" name="badge_text" class="form-control" value="<?php echo htmlspecialchars($beranda['badge_text'] ?? ''); ?>" placeholder="Contoh: REPOSITORI TUMBUHAN INDONESIA" required>
                            <p class="help-block">Label kecil dengan titik di atas judul utama.</p>
                        </div>

                        <div class="form-group">
                            <label>Judul Utama (Hero Title) <span class="text-danger">*</span></label>
                            <input type="text" name="hero_title" class="form-control" value="<?php echo htmlspecialchars($beranda['hero_title'] ?? ''); ?>" placeholder="Contoh: Tropical Inland Water" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi Ringkas (Hero Lead) <span class="text-danger">*</span></label>
                            <textarea name="hero_lead" class="form-control" rows="4" required><?php echo htmlspecialchars($beranda['hero_lead'] ?? ''); ?></textarea>
                            <p class="help-block">Paragraf pengantar misi dan tujuan Herbaquatic.</p>
                        </div>

                        <hr />
                        <h4>Pengaturan Tombol Aksi</h4>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Teks Tombol 1 (Oranye)</label>
                                    <input type="text" name="btn1_text" class="form-control" value="<?php echo htmlspecialchars($beranda['btn1_text'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tautan URL Tombol 1</label>
                                    <input type="text" name="btn1_url" class="form-control" value="<?php echo htmlspecialchars($beranda['btn1_url'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Teks Tombol 2 (Hijau Gelap)</label>
                                    <input type="text" name="btn2_text" class="form-control" value="<?php echo htmlspecialchars($beranda['btn2_text'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tautan URL Tombol 2</label>
                                    <input type="text" name="btn2_url" class="form-control" value="<?php echo htmlspecialchars($beranda['btn2_url'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <hr />
                        <button type="submit" name="simpan_teks" value="1" class="btn btn-success btn-block">
                            <i class="fa fa-save"></i> Simpan Perubahan Teks Beranda
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Kelola Slider Foto Beranda -->
        <div class="col-md-6">
            <div class="panel panel-info">
                <div class="panel-heading" style="display: flex; justify-content: space-between; align-items: center;">
                    <span><i class="fa fa-picture-o"></i> Slider Foto Beranda (Hero Slider)</span>
                    <a href="index.php?halaman=inputslide" class="btn btn-success btn-xs" style="color: #fff;">
                        <i class="fa fa-plus"></i> Tambah Slide
                    </a>
                </div>
                <div class="panel-body">
                    <p class="text-muted" style="margin-bottom: 15px;">
                        Foto-foto ini akan berputar otomatis di kartu visual beranda sebelah kanan.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr style="background-color: #f5f5f5;">
                                    <th style="width: 50px; text-align: center;">No</th>
                                    <th style="width: 100px; text-align: center;">Preview</th>
                                    <th>Judul & Lokasi Foto</th>
                                    <th style="width: 120px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $qSlides = mysqli_query($link, "SELECT * FROM `hero_slides` ORDER BY nomor_urut ASC, id_slide ASC");
                                if ($qSlides && mysqli_num_rows($qSlides) > 0) {
                                    $noSlide = 1;
                                    while ($s = mysqli_fetch_assoc($qSlides)) {
                                        $webPath = '../../images/' . htmlspecialchars($s['gambar']);
                            ?>
                                <tr>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <span class="badge" style="background-color: #337ab7;"><?php echo $noSlide; ?></span>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <img src="<?php echo $webPath; ?>" style="width: 80px; height: 55px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;" onerror="this.src='../../images/hero-slide-1.jpg'">
                                    </td>
                                    <td style="vertical-align: middle;">
                                        <strong><?php echo htmlspecialchars($s['judul']); ?></strong><br />
                                        <small class="text-muted"><i class="fa fa-map-marker"></i> <?php echo htmlspecialchars($s['deskripsi']); ?></small>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <a href="index.php?halaman=editslide&id=<?php echo $s['id_slide']; ?>" class="btn btn-info btn-xs" title="Edit Slide">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="index.php?halaman=beranda&aksi=hapus_slide&id=<?php echo $s['id_slide']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus slide ini?');" class="btn btn-danger btn-xs" title="Hapus Slide">
                                            <i class="fa fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                        $noSlide++;
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada slide foto. Silakan klik Tambah Slide.</td></tr>";
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
}

function inputslide() {
    global $link;

    if (isset($_POST['simpan_slide'])) {
        $judul     = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $tag       = trim($_POST['tag'] ?? '');
        $nomor     = intval($_POST['nomor_urut'] ?? 1);
        $gambar    = '';

        // Handle upload foto
        if (isset($_FILES['foto']) && is_uploaded_file($_FILES['foto']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $namaFile = 'hero_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $tujuan = '../../images/' . $namaFile;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                    $gambar = $namaFile;
                }
            }
        }

        // Jika tidak upload baru, izinkan ketik nama file / pilih gambar bawaan
        if (empty($gambar) && !empty($_POST['gambar_pilih'])) {
            $gambar = trim($_POST['gambar_pilih']);
        }

        if (empty($gambar)) {
            $gambar = 'hero-slide-1.jpg'; // default fallback
        }

        $stmt = mysqli_prepare($link, "INSERT INTO `hero_slides` (`nomor_urut`, `gambar`, `tag`, `judul`, `deskripsi`) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issss", $nomor, $gambar, $tag, $judul, $deskripsi);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Slide baru berhasil ditambahkan!'); window.location.replace('index.php?halaman=beranda');</script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Gagal menyimpan: " . htmlspecialchars(mysqli_error($link)) . "</div>";
        }
    }

    // Nomor urut berikutnya
    $nextNo = 1;
    $qMax = mysqli_query($link, "SELECT MAX(nomor_urut) AS max_no FROM `hero_slides`");
    if ($qMax && $rMax = mysqli_fetch_assoc($qMax)) {
        $nextNo = intval($rMax['max_no']) + 1;
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>TAMBAH SLIDE FOTO BERANDA</h2>
            <h5>Tambahkan foto pemandangan / habitat baru ke slider kartu beranda.</h5>
        </div>
    </div>
    <hr />

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">Formulir Tambah Slide</div>
                <div class="panel-body">
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Nomor Urut Tampil <span class="text-danger">*</span></label>
                            <input type="number" name="nomor_urut" class="form-control" value="<?php echo $nextNo; ?>" required style="max-width: 150px;">
                        </div>

                        <div class="form-group">
                            <label>Judul Foto / Objek <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Danau Oemasapoka" required>
                        </div>

                        <div class="form-group">
                            <label>Lokasi / Deskripsi Singkat <span class="text-danger">*</span></label>
                            <input type="text" name="deskripsi" class="form-control" placeholder="Contoh: Rote Ndao, Nusa Tenggara Timur (NTT)" required>
                        </div>



                        <div class="form-group">
                            <label>Upload File Gambar (JPG / PNG / WEBP)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <p class="help-block">Pilih file foto dari komputer Anda.</p>
                        </div>

                        <div class="form-group">
                            <label>Atau Gunakan Gambar Bawaan yang Ada</label>
                            <select name="gambar_pilih" class="form-control" style="max-width: 320px;">
                                <option value="">-- Unggah file di atas atau pilih di sini --</option>
                                <option value="hero-slide-1.jpg">hero-slide-1.jpg (Air Terjun / Sungai)</option>
                                <option value="laut.jpg">laut.jpg (Danau / Pesisir)</option>
                                <option value="laut2.jpg">laut2.jpg (Terumbu / Lamun)</option>
                            </select>
                        </div>

                        <hr />
                        <button type="submit" name="simpan_slide" value="1" class="btn btn-success">
                            <i class="fa fa-save"></i> Simpan Slide Baru
                        </button>
                        <a href="index.php?halaman=beranda" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Batal / Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php
}

function editslide() {
    global $link;

    $id = intval($_GET['id'] ?? 0);
    $q = mysqli_query($link, "SELECT * FROM `hero_slides` WHERE id_slide='$id'");
    if (!$q || mysqli_num_rows($q) == 0) {
        echo "<div class='alert alert-danger'>Slide tidak ditemukan!</div>";
        echo "<a href='index.php?halaman=beranda' class='btn btn-default'>Kembali</a>";
        return;
    }
    $d = mysqli_fetch_assoc($q);

    if (isset($_POST['update_slide'])) {
        $judul     = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $tag       = trim($_POST['tag'] ?? '');
        $nomor     = intval($_POST['nomor_urut'] ?? 1);
        $gambar    = $d['gambar'];

        if (isset($_FILES['foto']) && is_uploaded_file($_FILES['foto']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $namaFile = 'hero_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $tujuan = '../../images/' . $namaFile;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                    $gambar = $namaFile;
                }
            }
        }

        $stmt = mysqli_prepare($link, "UPDATE `hero_slides` SET `nomor_urut`=?, `gambar`=?, `tag`=?, `judul`=?, `deskripsi`=? WHERE `id_slide`=?");
        mysqli_stmt_bind_param($stmt, "issssi", $nomor, $gambar, $tag, $judul, $deskripsi, $id);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Perubahan slide berhasil disimpan!'); window.location.replace('index.php?halaman=beranda');</script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui: " . htmlspecialchars(mysqli_error($link)) . "</div>";
        }
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>EDIT SLIDE FOTO BERANDA</h2>
            <h5>Perbarui informasi atau gambar foto slide: <strong><?php echo htmlspecialchars($d['judul']); ?></strong></h5>
        </div>
    </div>
    <hr />

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">Formulir Edit Slide</div>
                <div class="panel-body">
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Nomor Urut Tampil <span class="text-danger">*</span></label>
                            <input type="number" name="nomor_urut" class="form-control" value="<?php echo htmlspecialchars($d['nomor_urut']); ?>" required style="max-width: 150px;">
                        </div>

                        <div class="form-group">
                            <label>Judul Foto / Objek <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($d['judul']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Lokasi / Deskripsi Singkat <span class="text-danger">*</span></label>
                            <input type="text" name="deskripsi" class="form-control" value="<?php echo htmlspecialchars($d['deskripsi']); ?>" required>
                        </div>



                        <div class="form-group">
                            <label>Gambar Saat Ini</label><br />
                            <img src="../../images/<?php echo htmlspecialchars($d['gambar']); ?>" style="max-width: 200px; height: 120px; object-fit: cover; border-radius: 6px; border: 1px solid #ccc;" onerror="this.src='../../images/hero-slide-1.jpg'"><br />
                            <small class="text-muted">Nama file: <?php echo htmlspecialchars($d['gambar']); ?></small>
                        </div>

                        <div class="form-group">
                            <label>Ganti Gambar (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <p class="help-block">Kosongkan jika tidak ingin mengganti gambar.</p>
                        </div>

                        <hr />
                        <button type="submit" name="update_slide" value="1" class="btn btn-success">
                            <i class="fa fa-save"></i> Simpan Perubahan Slide
                        </button>
                        <a href="index.php?halaman=beranda" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Batal / Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php
}


// =========================================================================
// KELOLA VISI, MISI & TUJUAN
// =========================================================================

function kelolavisimisi() {
    global $link;

    // 1. Pastikan tabel `visi_misi` tersedia
    mysqli_query($link, "CREATE TABLE IF NOT EXISTS `visi_misi` (
        `id` INT(11) NOT NULL PRIMARY KEY,
        `label_fondasi` VARCHAR(255) DEFAULT 'FONDASI KELEMBAGAAN',
        `judul_utama` VARCHAR(255) DEFAULT 'Visi, Misi & Tujuan Herbaquatic Indonesia',
        `subjudul` TEXT,
        `card1_judul` VARCHAR(255) DEFAULT 'Visi & Misi',
        `card1_isi` TEXT,
        `card1_badge` VARCHAR(255) DEFAULT 'Jaringan Komunitas & Akademisi Terpadu',
        `card2_judul` VARCHAR(255) DEFAULT 'Tujuan',
        `card2_isi` TEXT,
        `card2_badge` VARCHAR(255) DEFAULT 'Pertukaran Informasi Biodiversitas Global',
        `updated_at` DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Inisialisasi default row jika tabel `visi_misi` kosong
    $checkV = mysqli_query($link, "SELECT id FROM `visi_misi` WHERE id=1");
    if (!$checkV || mysqli_num_rows($checkV) == 0) {
        mysqli_query($link, "INSERT INTO `visi_misi` (`id`, `label_fondasi`, `judul_utama`, `subjudul`, `card1_judul`, `card1_isi`, `card1_badge`, `card2_judul`, `card2_isi`, `card2_badge`, `updated_at`) VALUES (
            1,
            'FONDASI KELEMBAGAAN',
            'Visi, Misi & Tujuan Herbaquatic Indonesia',
            'Komitmen ilmiah Herbaquatic Indonesia dalam melestarikan plasma nutfah perairan nusantara.',
            'Visi & Misi',
            'Herbaquatic Indonesia menyatukan orang-orang dengan minat yang sama dalam memahami dan mengenal tumbuhan air dan habitat perairan di Indonesia.',
            'Jaringan Komunitas & Akademisi Terpadu',
            'Tujuan',
            'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
            'Pertukaran Informasi Biodiversitas Global',
            NOW()
        )");
    }

    // Handle Simpan Form
    if (isset($_POST['simpan_visimisi'])) {
        $label_fondasi = trim($_POST['label_fondasi'] ?? '');
        $judul_utama   = trim($_POST['judul_utama'] ?? '');
        $subjudul      = trim($_POST['subjudul'] ?? '');
        $card1_judul   = trim($_POST['card1_judul'] ?? '');
        $card1_isi     = trim($_POST['card1_isi'] ?? '');
        $card1_badge   = trim($_POST['card1_badge'] ?? '');
        $card2_judul   = trim($_POST['card2_judul'] ?? '');
        $card2_isi     = trim($_POST['card2_isi'] ?? '');
        $card2_badge   = trim($_POST['card2_badge'] ?? '');

        $stmt = mysqli_prepare($link, "UPDATE `visi_misi` SET `label_fondasi`=?, `judul_utama`=?, `subjudul`=?, `card1_judul`=?, `card1_isi`=?, `card1_badge`=?, `card2_judul`=?, `card2_isi`=?, `card2_badge`=?, `updated_at`=NOW() WHERE `id`=1");
        mysqli_stmt_bind_param($stmt, "sssssssss", $label_fondasi, $judul_utama, $subjudul, $card1_judul, $card1_isi, $card1_badge, $card2_judul, $card2_isi, $card2_badge);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Data Visi, Misi & Tujuan berhasil disimpan!'); window.location.replace('index.php?halaman=visimisi');</script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Gagal menyimpan: " . htmlspecialchars(mysqli_error($link)) . "</div>";
        }
    }

    // Ambil data terkini
    $q = mysqli_query($link, "SELECT * FROM `visi_misi` WHERE id=1 LIMIT 1");
    $vm = mysqli_fetch_assoc($q);
    if (!$vm) {
        $vm = [
            'label_fondasi' => 'FONDASI KELEMBAGAAN',
            'judul_utama'   => 'Visi, Misi & Tujuan Herbaquatic Indonesia',
            'subjudul'      => 'Komitmen ilmiah Herbaquatic Indonesia dalam melestarikan plasma nutfah perairan nusantara.',
            'card1_judul'   => 'Visi & Misi',
            'card1_isi'     => 'Herbaquatic Indonesia menyatukan orang-orang dengan minat yang sama dalam memahami dan mengenal tumbuhan air dan habitat perairan di Indonesia.',
            'card1_badge'   => 'Jaringan Komunitas & Akademisi Terpadu',
            'card2_judul'   => 'Tujuan',
            'card2_isi'     => 'Herbaquatic Indonesia bertujuan untuk mempromosikan studi, konservasi dan spesies tumbuhan air Indonesia dan dunia dan untuk menyediakan forum untuk pertukaran informasi.',
            'card2_badge'   => 'Pertukaran Informasi Biodiversitas Global'
        ];
    }
?>
    <div class="row">
        <div class="col-md-12">
            <h2>Kelola Visi, Misi & Tujuan</h2>
            <h5>Atur konten bagian "Visi, Misi & Tujuan Herbaquatic Indonesia" pada halaman utama website.</h5>
        </div>
    </div>
    <hr />

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading" style="font-weight: 600; font-size: 15px;">
                    <i class="fa fa-pencil-square-o"></i> Form Pengaturan Bagian Visi, Misi & Tujuan
                </div>
                <div class="panel-body">
                    <form method="post" action="">
                        <div class="panel panel-info">
                            <div class="panel-heading" style="font-weight: bold;">
                                <i class="fa fa-header"></i> Header Bagian (Section Header)
                            </div>
                            <div class="panel-body">
                                <div class="form-group">
                                    <label>Label Atas (Kategori / Tag Fondasi)</label>
                                    <input type="text" name="label_fondasi" class="form-control" value="<?php echo htmlspecialchars($vm['label_fondasi'] ?? ''); ?>" required placeholder="Contoh: FONDASI KELEMBAGAAN">
                                    <p class="help-block">Teks kecil di atas judul utama.</p>
                                </div>
                                <div class="form-group">
                                    <label>Judul Utama Bagian</label>
                                    <input type="text" name="judul_utama" class="form-control" value="<?php echo htmlspecialchars($vm['judul_utama'] ?? ''); ?>" required placeholder="Contoh: Visi, Misi & Tujuan Herbaquatic Indonesia">
                                </div>
                                <div class="form-group">
                                    <label>Subjudul / Deskripsi Pendukung</label>
                                    <textarea name="subjudul" class="form-control" rows="2" placeholder="Deskripsi ringkas"><?php echo htmlspecialchars($vm['subjudul'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-6">
                                <div class="panel panel-success">
                                    <div class="panel-heading" style="font-weight: bold;">
                                        <i class="fa fa-leaf"></i> Kartu 1 (Kiri - Visi & Misi)
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label>Judul Kartu 1</label>
                                            <input type="text" name="card1_judul" class="form-control" value="<?php echo htmlspecialchars($vm['card1_judul'] ?? ''); ?>" required placeholder="Contoh: Visi & Misi">
                                        </div>
                                        <div class="form-group">
                                            <label>Isi Konten Kartu 1</label>
                                            <textarea name="card1_isi" class="form-control" rows="6" required placeholder="Isi uraian visi & misi..."><?php echo htmlspecialchars($vm['card1_isi'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Badge / Tag Bawah Kartu 1</label>
                                            <input type="text" name="card1_badge" class="form-control" value="<?php echo htmlspecialchars($vm['card1_badge'] ?? ''); ?>" placeholder="Contoh: Jaringan Komunitas & Akademisi Terpadu">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-6">
                                <div class="panel panel-warning">
                                    <div class="panel-heading" style="font-weight: bold;">
                                        <i class="fa fa-globe"></i> Kartu 2 (Kanan - Tujuan)
                                    </div>
                                    <div class="panel-body">
                                        <div class="form-group">
                                            <label>Judul Kartu 2</label>
                                            <input type="text" name="card2_judul" class="form-control" value="<?php echo htmlspecialchars($vm['card2_judul'] ?? ''); ?>" required placeholder="Contoh: Tujuan">
                                        </div>
                                        <div class="form-group">
                                            <label>Isi Konten Kartu 2</label>
                                            <textarea name="card2_isi" class="form-control" rows="6" required placeholder="Isi uraian tujuan..."><?php echo htmlspecialchars($vm['card2_isi'] ?? ''); ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Badge / Tag Bawah Kartu 2</label>
                                            <input type="text" name="card2_badge" class="form-control" value="<?php echo htmlspecialchars($vm['card2_badge'] ?? ''); ?>" placeholder="Contoh: Pertukaran Informasi Biodiversitas Global">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 15px;">
                            <button type="submit" name="simpan_visimisi" value="1" class="btn btn-primary btn-lg">
                                <i class="fa fa-save"></i> Simpan Perubahan Visi & Misi
                            </button>
                            <a href="../../#visi-misi" target="_blank" rel="noopener" class="btn btn-default btn-lg" style="margin-left: 10px;">
                                <i class="fa fa-external-link"></i> Lihat di Website
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php
}

function kelolatentang() {
    require_once __DIR__ . '/tentang_helper.php';
    admin_kelolatentang();
}
