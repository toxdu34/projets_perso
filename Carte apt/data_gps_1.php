<?php
//informations de conn à la base de données
$URL = "irioso.sql.free.fr";
$user = "irioso";
$pass = "963364";
$db_name = "irioso";

//récupération des entrées du script
$json = file_get_contents('php://input');
$obj = json_decode($json);

$latitude = 10;//$obj->lat;
$longitude = 20;//$obj->lon;
$now = 30;//$obj->timestamp;
$id_phone = 2 ;


// Insertion dans la BD
$conn = mysqli_connect($URL, $user, $pass, $db_name);

$sql_str = "INSERT INTO data_gps (longitude, latitude, id_phone, timestamp) VALUES (?, ?, ?, ?)";
$stmt1 = mysqli_prepare($conn, $sql_str);

mysqli_stmt_bind_param($stmt1, 'ssss', $longitude, $latitude, $id_phone, $now);
mysqli_stmt_execute($stmt1);
mysqli_commit($conn);

// Vérification des points aberrants
$req1 = "SELECT data_gps_consolidee.id FROM data_gps_consolidee, data_gps WHERE data_gps_consolidee.id = (SELECT MAX(id) FROM data_gps_consolidee) AND data_gps_consolidee.id_data_gps=data_gps.id AND data_gps.id_phone=2";
$result1 = mysqli_query($conn,$req1);
$result1=mysqli_fetch_assoc($result1);

print_r($result1["id"]);

$req2 = "SELECT id_data_gps FROM data_gps_consolidee WHERE id=".$result1["id"];
$result2 = mysqli_query($conn,$req2);
$result2=mysqli_fetch_assoc($result2);
print_r($result2);
$req3 = "SELECT * FROM data_gps WHERE id= ".$result2["id_data_gps"] ;
$result3 = mysqli_query($conn,$req3);
$result3=mysqli_fetch_assoc($result3);

function distance($lat1,$lat2,$long1,$long2){
	$delta_lat=deg2rad($lat2)-deg2rad($lat1);
	$delta_long=deg2rad($long2)-deg2rad($long1);

	$a=sin($delta_lat/2)**2+cos($lat1)*cos($lat2)*sin($delta_long/2)**2;

	$c=2*asin(sqrt($a));

	$distance=6371000*$c;
	
return $distance;
}
	
$distance=distance($latitude, $result3["latitude"], $longitude, $result3["longitude"]);
$temps=$now-$result3["timestamp"];
$vitesse=$distance/$temps;

if($vitesse<100){
	// on peut insérer la donnée GPS dans la table consolidée
	$req4="INSERT INTO data_gps_consolidee(id_data_gps) VALUES (SELECT id FROM data_gps WHERE id = (SELECT MAX(id) FROM data_gps))";
	$stmt2 = mysqli_prepare($conn, $sql_str);
	mysqli_stmt_bind_param($stmt2, 'ssss', $longitude, $latitude, $id_phone, $now);
	mysqli_stmt_execute($stmt2);
	mysqli_commit($conn);
}

mysqli_close($conn);

?>

