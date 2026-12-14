<?php 

require_once 'config.php';
require_once 'function.php';

if (isset($_GET['key'])) {
    $key = $_GET["key"];
    if($key == ''){
         $query = "SELECT * FROM data ORDER By id DESC LIMIT 5";
        $result = mysqli_query($conn, $query);
        $response = array();
        while( $row = mysqli_fetch_array($result) ){
       $dna=new dna;
        $spesies=$dna->spesies($row['2']);
        $ujungdaun=$dna->ujungdaun($row['3']);
        $tepidaun=$dna->tepidaun($row['4']);
        $permukaandaun=$dna->permukaandaun($row['9']);
        $dudukandaun=$dna->dudukandaun($row['10']);
        $pangkaldaun=$dna->pangkaldaun($row['11']);
        $bentukdaun=$dna->bentukdaun($row['12']);
        $tulangdaun=$dna->tulangdaun($row['13']);
       
        $h['id'] = $row["id"];
        $h['nama'] = $row["nama_daun"];
        $h['spesies']=$spesies;
        $h['ujungdaun']=$ujungdaun;
        $h['tepidaun']=$tepidaun;
        $h['Warnatua'] =$row["warna_tua"];
        $h['Warnamuda'] = $row["warna_muda"];
        $h['ukuranpanjang'] = $row["ukuran_panjang"];
        $h['ukuranlebar'] = $row["ukuran_lebar"];
        $h['permukaandaun']=$permukaandaun;
        $h['dudukandaun']=$dudukandaun;
        $h['pangkaldaun']=$pangkaldaun;
        $h['bentukdaun']=$bentukdaun;
        $h['tulangdaun']=$tulangdaun;
        $h['fotokal'] = $row["foto"];
        array_push($response, $h);
        }
         echo json_encode($response); 
        
    }
    
 else {
      $query = "SELECT * FROM data WHERE nama_daun LIKE '%$key%'";
        $result = mysqli_query($conn, $query);
        $response = array();
        while( $row = mysqli_fetch_array($result) ){
       $dna=new dna;
        $spesies=$dna->spesies($row['2']);
        $ujungdaun=$dna->ujungdaun($row['3']);
        $tepidaun=$dna->tepidaun($row['4']);
        $permukaandaun=$dna->permukaandaun($row['9']);
        $dudukandaun=$dna->dudukandaun($row['10']);
        $pangkaldaun=$dna->pangkaldaun($row['11']);
        $bentukdaun=$dna->bentukdaun($row['12']);
        $tulangdaun=$dna->tulangdaun($row['13']);
       
        $h['id'] = $row["id"];
        $h['nama'] = $row["nama_daun"];
        $h['spesies']=$spesies;
        $h['ujungdaun']=$ujungdaun;
        $h['tepidaun']=$tepidaun;
        $h['Warnatua'] =$row["warna_tua"];
        $h['Warnamuda'] = $row["warna_muda"];
        $h['ukuranpanjang'] = $row["ukuran_panjang"];
        $h['ukuranlebar'] = $row["ukuran_lebar"];
        $h['permukaandaun']=$permukaandaun;
        $h['dudukandaun']=$dudukandaun;
        $h['pangkaldaun']=$pangkaldaun;
        $h['bentukdaun']=$bentukdaun;
        $h['tulangdaun']=$tulangdaun;
        $h['fotokal'] = $row["foto"];
    array_push($response, $h);
        }
        echo json_encode($response); 
       
}
}
mysqli_close($conn);

?>