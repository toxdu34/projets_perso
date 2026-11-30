<?php


$URL = "localhost" ;
	$user = "scott" ;
	$password = "Sa****" ;
	$db_name = "liste_eleves" ;


$connexion = mysqli_connect($URL,$user,$password,$db_name);
//	$connexion = new mysqli($URL,$user,$password,$db_name);
	


$json = file_get_contents('php://input');
$obj = json_decode($json);

$nom = $obj->nom ; //suppose qu'il existe un label 'nom' dans l'entrée
$prenom = $obj->prenom ; //suppose qu'il existe un label 'prenom' dans l'entrée
$age=23;


$sql_str = "INSERT INTO eleves (nom, prenom,age) VALUES (?, ?,?)";

	$stmt = mysqli_prepare($connexion, $sql_str);
	mysqli_stmt_bind_param($stmt, 'sss', $nom, $prenom,$age);
	mysqli_stmt_execute($stmt);
	mysqli_commit($connexion);


	$sql = "SELECT nom as nb FROM eleves";
	$res = mysqli_query($connexion, $sql);
	$row = $res->fetch_assoc();
	echo(json_encode(array('reponse' => $row['nb'])));


    mysqli_close($connexion);


?>