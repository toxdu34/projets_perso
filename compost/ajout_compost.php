<?php 

$URL = "localhost" ;
$user = "scott" ;
$password = "Sa****" ;
$db_name = "Composmart" ;
$conn = mysqli_connect($URL,$user,$password,$db_name);


if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

 if (isset($_POST['param'])) {
    $params=$_POST['param'];
    $sql_str = "INSERT INTO Composts (lon,lat) VALUES (?,?)";
    $stmt = mysqli_prepare($conn, $sql_str);
        if (!$stmt) {
        die("Erreur de préparation : " . $conn->error);
    }

    // Liaison des paramètres
echo "cocou1";
$lon=1;
$lat=0;

    $stmt->bind_param("ii", $lon,$lat);
    echo "coucou";
    // Exécution
    if ($stmt->execute()) {
        // Commit si tout va bien
        $conn->commit();
        echo "Insertion réussie.\n";
    } else {
        // Rollback en cas d’erreur
        $conn->rollback();
        echo "Erreur d'insertion : " . $stmt->error;
    }
    
}





?>