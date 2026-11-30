<?php
	//informations de connexion à la base de données
	
	$URL = "sql.free.fr" ;
	$user = "irioso" ;
	$password = "963364" ;
	$db_name = "irioso" ;

	$groupe = 2 ;
	printf($groupe . '<br>') ;

	$connexion = mysqli_connect($URL,$user,$password,$db_name);
//	$connexion = new mysqli($URL,$user,$password,$db_name);
	
	
	//récupération des entrées du script
	$json = file_get_contents('php://input');
	$obj = json_decode($json);
	
	$nom = $obj->nom ; //suppose qu'il existe un label 'nom' dans l'entrée
	$prenom = $obj->prenom ; //suppose qu'il existe un label 'prenom' dans l'entrée

	
	// Insertion dans la BD
	$conn = mysqli_connect($URL, $user, $pass, $db_name);
	
	$sql_str = "INSERT INTO eleves (nom, prenom) VALUES (?, ?)";
	$stmt = mysqli_prepare($conn, $sql_str);
	mysqli_stmt_bind_param($stmt, 'ss', $nom, $prenom);
	mysqli_stmt_execute($stmt);
	mysqli_commit($conn);
	
	
	$sql = "SELECT nom as nn FROM eleves where nom=".$nom."AND prenom=".$prenom;
	$res = mysqli_query($conn, $sql);
	$row = $res->fetch_assoc();
	echo(json_encode(array('reponse' => "Vous êtes bien dans notre BD")));
	mysqli_close($conn);

?>

