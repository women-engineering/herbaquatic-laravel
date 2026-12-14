
<?php

require_once 'config.php';

if (isset($_GET['key'])) {
    $key = $_GET["key"];
    if ($key == ''){
        $query = "SELECT * FROM data_sulawesi ORDER BY id_sulawesi ASC limit 5";
    $result = mysqli_query($conn, $query);

    $response = array();

    while( $row = mysqli_fetch_assoc($result) ){ // perulangan dari fetching asosiativ

        array_push($response,
        array(
            'IdSulawesi'=>$row['id_sulawesi'], 
            'Jenis'=> $row['jenis'],  
            'Suku'=>$row['suku'],
            'fotosul' => $row["foto_sulawesi"])
        );
    }

    $a= json_encode($response);  // enchoding kedalam JSON dari array
    echo $a;
    } else {
     $query = "SELECT * FROM data_sulawesi WHERE jenis LIKE '%$key%'";
        $result = mysqli_query($conn, $query);
        $response = array();
        while( $row = mysqli_fetch_assoc($result) ){
            array_push($response, 
            array(  'IdSulawesi'=>$row['id_sulawesi'], 
            'Jenis'=> $row['jenis'],  
            'Suku'=>$row['suku'],
            'fotosul' => $row["foto_sulawesi"])
            );
        }
        echo json_encode($response);      
    }
    }

?>