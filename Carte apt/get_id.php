<?php
$URL = "localhost" ;
	$user = "scott" ;
	$password = "Sa****" ;
	$db_name = "id_client" ;


$connexion = mysqli_connect($URL,$user,$password,$db_name);
	
		
				
		

$json = file_get_contents('php://input');
$obj = json_decode($json);

$nom = $obj->nom ; //suppose qu'il existe un label 'nom' dans l'entrée
$prenom = $obj->prenom ; //suppose qu'il existe un label 'prenom' dans l'entrée



	$sql = "SELECT id as id FROM clients where nom like '". $nom. "'";
	$res = mysqli_query($connexion, $sql);
	$row = $res->fetch_assoc();
	echo(json_encode(array('reponse' => $row['id'])));


    mysqli_close($connexion);


?>