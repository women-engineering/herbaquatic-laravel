<?php 
include "fungsi.php";
$dna=new dna; //untuk koneksi pada json 
$link=$dna->koneksi();

if(isset($_POST['tombol'])){
    $tombol=$_POST['tombol'];
    if ($tombol=='login') {
        $user=$_POST['user'];
        $password=md5($_POST['password']);

        //cek tabel login
        $q=mysqli_query($link,"SELECT user FROM login WHERE user=\"$user\" AND password='$password'");
        $j=mysqli_num_rows($q);

        if(empty($j)){
            $msg="gaada";
        }
        else{
            session_start();
            $_SESSION['user']=$user;
            $msg="ada";
        }
        echo json_encode($msg);
    }
}
?>