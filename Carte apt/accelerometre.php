<?php

// $URL = "irioso.sql.free.fr";
// 	$user = "irioso";
// 	$password = "963364";
// 	$db_name = "irioso";

$URL = "irioso.sql.free.fr" ;
	$user = "irioso" ;
	$password = "963364" ;
	$db_name = "irioso" ;
    
	

	$connexion = mysqli_connect($URL,$user,$password,$db_name);
// //	$connexion = new mysqli($URL,$user,$password,$db_name);

$json = file_get_contents('php://input');
$obj = json_decode($json);
	
	$x = $obj->x ; //suppose qu'il existe un label 'nom' dans l'entrée
	$y = $obj->y ; //suppose qu'il existe un label 'prenom' dans l'entrée
    $z=  $obj->z;
   
	$nb=2;
    $t=19;
    $id=1;
	// Insertion dans la BD
	
	
	$sql_str = "INSERT INTO data_accelero (x,y,z,id_phone,timestamp) VALUES (?,?,?,?,?)";
    
	$stmt = mysqli_prepare($connexion, $sql_str);
	mysqli_stmt_bind_param($stmt, 'sssss', $x, $y,$z,$nb,$t);
	mysqli_stmt_execute($stmt);
	mysqli_commit($connexion);
	
	