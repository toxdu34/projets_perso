<?php
	//informations de connexion à la base de données
	
	// $URL = "sql.free.fr" ;
	// $user = "irioso" ;
	// $password = "963364" ;
	// $db_name = "irioso" ;

    $URL = "localhost" ;
	$user = "scott" ;
	$password = "Sa****" ;
	$db_name = "irioso" ;

//Connexion a la base :
$connexion = mysqli_connect($URL,$user,$password,$db_name);
if(mysqli_errno($connexion)){
    echo('<br>La connexion a échouée ! <br>');}


else{
    echo"<br> Connexion à la base avec succès !<br>";


	$groupe = 2 ;
	printf($groupe . '<br>') ;

}
		
	
	//récupération des entrées du script
	$json = file_get_contents('php://input');
	$obj = json_decode($json);

$req = "SELECT longitude,latitude,timestamp FROM data_gps WHERE timestamp=(SELECT max(timestamp) FROM data_gps WHERE `id_phone` = " . $id_phone.")";
$result = mysqli_query($connexion, $req);
$ma_position = $result -> fetch_array(MYSQLI_ASSOC);
echo $ma_position;


$req = "SELECT longitude,latitude FROM lieux_d_interet" ;
$result = mysqli_query($connexion, $req);
$ma_position = $result -> fetch_array(MYSQLI_ASSOC);


	?>