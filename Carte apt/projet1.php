<?php

function main() {

	$URL = "sql.free.fr" ;
	$user = "irioso" ;
	$password = "963364" ;
	$db_name = "irioso" ;

	$groupe = 2 ;
	printf($groupe . '<br>') ;

	$connexion = mysqli_connect($URL,$user,$password,$db_name);
//	$connexion = new mysqli($URL,$user,$password,$db_name);
	if(mysqli_errno($connexion)){
		echo('La connexion a échouée ! ');
	}
	else{
		echo('Vous êtes connectés à votre base de données !<BR>');}
				
		$req = 'SELECT * FROM data_gps WHERE `id_phone` = ' . $groupe  ;		
		printf($req .'<br>') ; 
        $result = mysqli_query($connexion, $req);   
        printf("Select a retourné %d lignes.<br>", $result->num_rows);
        if($result){
        	// cycle through results
        	printf("<br> result est non vide <br>") ;
        	while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
        		printf($row["id"] . "<br>") ;
       	 	}
       	}
       	else{printf("<br> result est vide <br>") ;
		}
       	
	mysqli_commit($connexion) ;
    mysqli_close($connexion);
}

main() ;    
?>
