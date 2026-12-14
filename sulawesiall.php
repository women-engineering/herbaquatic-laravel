<?php 

require_once 'config.php';

if (isset($_GET['key'])) {
    $key = $_GET["key"];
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
 else {
        $query = "SELECT * FROM data_sulawesi";
        $result = mysqli_query($conn, $query);
        $response = array();
        while( $row = mysqli_fetch_assoc($result) ){
            array_push($response, 
            array(
                 
                   'IdSulawesi'=>$row['id_sulawesi'], 
            'Jenis'=> $row['jenis'],  
            'Suku'=>$row['suku'],
            'fotosul' => $row["foto_sulawesi"])
            );
        }
        echo json_encode($response);   
    
}

mysqli_close($conn);

?>