<?php 

require_once 'config.php';

if (isset($_GET['key'])) {
    $key = $_GET["key"];
        $query = "SELECT * FROM dunia WHERE commoname LIKE '%$key%'";
        $result = mysqli_query($conn, $query);
        $response = array();
        while( $row = mysqli_fetch_assoc($result) ){
               array_push($response,
                array ('id' =>$row["id_dunia"],
                'commoname' =>$row['commoname'],
                'kingdom'=>$row["kingdom"],
                'ordo' =>$row["ordo"],
                'family' =>$row["family"],
                'genus' =>$row["genus"],
                'species' =>$row["species"],
                'fotodun' =>$row["foto"])
           );
        }
        echo json_encode($response); 
    }
    
 else {
        $query = "SELECT * FROM dunia";
        $result = mysqli_query($conn, $query);
        $response = array();
        while( $row = mysqli_fetch_assoc($result) ){
                
               array_push($response,
                array ('id' =>$row["id_dunia"],
                'commoname' =>$row['commoname'],
                'kingdom'=>$row["kingdom"],
                'ordo' =>$row["ordo"],
                'family' =>$row["family"],
                'genus' =>$row["genus"],
                'species' =>$row["species"],
                'fotodun' =>$row["foto"])
           );
    }
     echo json_encode($response); 
}

mysqli_close($conn);

?>