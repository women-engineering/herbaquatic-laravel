
<?php

require_once 'config.php';

    $query = "SELECT * FROM about ORDER BY id_about DESC limit 1";
    $result = mysqli_query($conn, $query);

    $response = array();

    while( $row = mysqli_fetch_assoc($result) ){ // perulangan dari fetching asosiativ

    $h['id'] = $row["id_about"];
    $h['visi'] = $row["visi"];
    $h['misi'] = $row["misi"];
    $h['judul'] = $row["judul_about"];
    $h['isi'] = $row["isi_about"];
    $h['foto'] = $row["foto_about"];
    array_push($response, $h);
    }

    $a= json_encode($response);  // enchoding kedalam JSON dari array
    echo $a;

?>
