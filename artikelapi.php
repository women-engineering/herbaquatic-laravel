
<?php

require_once 'config.php';
    $query = "SELECT * FROM artikel ORDER BY id_artikel DESC limit 5";
    $result = mysqli_query($conn, $query);

    $response = array();

    while( $row = mysqli_fetch_assoc($result) ){ // perulangan dari fetching asosiativ

    $h['id'] = $row["id_artikel"];
    $h['judul'] = $row["judul"];
    $h['tanggal'] = $row["tanggal"];
     $h['isi'] = $row["isi"];
    $h['foto'] = $row["foto"];
    array_push($response, $h);
    }

    $a= json_encode($response);  // enchoding kedalam JSON dari array
    echo $a;

?>
