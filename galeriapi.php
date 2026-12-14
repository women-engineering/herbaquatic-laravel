
<?php

require_once 'config.php';

    $query = "SELECT * FROM galeri ORDER BY id_galeri DESC limit 5";
    $result = mysqli_query($conn, $query);

    $response = array();

    while( $row = mysqli_fetch_assoc($result) ){ // perulangan dari fetching asosiativ

    $h['id'] = $row["id_galeri"];
    $h['judul'] = $row["judul"];
    $h['url'] = $row["url"];
    array_push($response, $h);
    }

    $a= json_encode($response);  // enchoding kedalam JSON dari array
    echo $a;

?>
