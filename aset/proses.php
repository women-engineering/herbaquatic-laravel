<?php
include "fungsi.php";
$dna=new dna;
$link=$dna->koneksi();

if($_POST['p']=="artikel"){
    $pk=$_POST['pk'];
    $query=mysqli_query($link,"SELECT id_artikel,judul,tanggal,isi,foto FROM artikel WHERE id_artikel='$pk'");
    $d=mysqli_fetch_row($query);
    $data=array('id_artikel'=>$d[0],'judul'=>$d[1],'tanggal'=>$d[2],'isi'=>$d[3],'foto'=>"<img class=img img-responsive src='aquadmin/foto/$d[4]'width=560>");
    echo json_encode($data);
}

elseif($_POST['p']=="leaf"){
    $pk=$_POST['pk'];
    $query=mysqli_query($link,"SELECT id,nama_daun,id_spesies,id_ujungdaun,id_tepidaun,warna_tua,warna_muda,ukuran_panjang,ukuran_lebar,id_permukaan,id_dudukan,id_pangkal,id_bentuk,id_tulang,nama,panjang_dna,dna,foto FROM data WHERE id='$pk'");
    $d=mysqli_fetch_row($query);
    $dna=new dna;
    $spesies=$dna->spesies($d['2']);
    $ujungdaun=$dna->ujungdaun($d['3']);
    $tepidaun=$dna->tepidaun($d['4']);
    $permukaandaun=$dna->permukaandaun($d['9']);
    $dudukandaun=$dna->dudukandaun($d['10']);
    $pangkaldaun=$dna->pangkaldaun($d['11']);
    $bentukdaun=$dna->bentukdaun($d['12']);
    $tulangdaun=$dna->tulangdaun($d['13']);
    $data=array('id'=>$d[0],'nama_daun'=>$d[1],'id_spesies'=>$spesies,'id_ujungdaun'=>$ujungdaun,'id_tepidaun'=>$tepidaun,'warna_tua'=>$d[5],'warna_muda'=>$d[6],'ukuran_panjang'=>$d[7],'ukuran_lebar'=>$d[8],'id_permukaan'=>$permukaandaun,'id_dudukan'=>$dudukandaun,'id_pangkal'=>$pangkaldaun,'id_bentuk'=>$bentukdaun,'id_tulang'=>$tulangdaun);
    echo json_encode($data);
}
?>