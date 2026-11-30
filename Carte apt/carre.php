<?php
$URL = "localhost" ;
	$user = "scott" ;
	$password = "Sa****" ;
	$db_name = "carre" ;


$connexion = mysqli_connect($URL,$user,$password,$db_name);
	
		
				
		

$json = file_get_contents('php://input');
$obj = json_decode($json);

$id = $obj->id ; //suppose qu'il existe un label 'nom' dans l'entrée
$x = $obj->x ; //suppose qu'il existe un label 'prenom' dans l'entrée
$y = $obj->y ; //suppose qu'il existe un label 'prenom' dans l'entrée



	$sql = "insert into carre (id,x,y) values (?,?,?)";
    $stmt = mysqli_prepare($connexion, $sql);
	mysqli_stmt_bind_param($stmt, 'sss', $id, $x,$y);
	mysqli_stmt_execute($stmt);
	mysqli_commit($connexion);
	

    mysqli_close($connexion);


?>