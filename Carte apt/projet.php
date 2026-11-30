<?php

function main() {

	$URL = "localhost" ;
	$user = "scott" ;
	$password = "Sa****" ;
	$db_name = "irioso" ;

	$groupe = 2 ;
	printf($groupe . '<br>') ;

	$connexion = mysqli_connect($URL,$user,$password,$db_name);
//	$connexion = new mysqli($URL,$user,$password,$db_name);
	if(mysqli_errno($connexion)){
		echo('La connexion a échouée ! ');
	}
	else{
		echo('Vous êtes connectés à  votre base de données !<BR>');}
		
		/*
		$req = 'SELECT * FROM data_gps WHERE `id_phone` = ' . $groupe  ;		
		printf($req .'<br>') ; 
        $result = mysqli_query($connexion, $req);   
        printf("Select a retournÃ© %d lignes.<br>", $result->num_rows);
        if($result){
        	// cycle through results
        	printf("<br> result est non vide <br>") ;
        	while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
        		printf($row["id"] . "<br>") ;
       	 	}
       	}
       	else{printf("<br> result est vide <br>") ;
		}
		*/
       	print(extract_position(2,$connexion,7));
		print(trajet_identifie($connexion,5,11,2));
		
	mysqli_commit($connexion) ;
    mysqli_close($connexion);
}

main() ;  

function extract_position($id_phone,$connexion,$temps_donne){
	 $req = "SELECT longitude,latitude,timestamp FROM data_gps WHERE `id_phone` = " . $id_phone;
	 $result = mysqli_query($connexion, $req); 
	 
	 $temps_min=0;
	 $temps_max=999999999999999999999999999999999;
	 $long_min=0;
	 $lat_min=0;
	 $long_max=9999999999999999999999999999999999;
	 

	 while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
		if ($row["timestamp"]==$temps_donne){
			echo "le temps correspond donc les coordonnées sont".$row["latitude"].$row["longitude"];
		} 
		elseif ($row["timestamp"]<$temps_donne && $row["timestamp"]>$temps_min) {
			$temps_min= $row["timestamp"];
			$long_min= $row["longitude"];
			$lat_min= $row["latitude"];

		}
       	 	
		else {
				$temps_max= $row["timestamp"];
				$long_max= $row["longitude"];
				$lat_max= $row["latitude"];
		}
			
	 }
	 echo $temps_max."<br>";
	 echo $temps_min."<br>";
	 echo "lat max : ".$lat_max;
	 echo "lat min : ".$lat_min;
	 echo "long max : ".$long_max;
	 echo "long min : ".$long_min;

	$ratio=($temps_donne-$temps_min)/($temps_max-$temps_min);
	echo "ratio".$ratio;
	 $long_finale=$long_min+$ratio*($long_max-$long_min);
	 $lat_finale=$lat_min+$ratio*($lat_max-$lat_min);
	 echo "<b><br><br>pour le temps ".$temps_donne." les coordonnées estimées sont :"; 
	 echo "<br>long finale : ".$long_finale;
	 echo "<br>lat finale : ".$lat_finale."</b>";
	// ############
	 $nouv_temps=["timestamp"=>$temps_donne,"longitude"=>$long_finale,"latitude"=>$lat_finale];
	//############
	return $nouv_temps;
	 
	}

function trajet_identifie($connexion,$temps_debut_estimation,$temps_fin_estimation,$id_phone){
	$req = "SELECT longitude,latitude,timestamp FROM data_gps WHERE `id_phone`=2 AND timestamp>=".$temps_debut_estimation." and timestamp<=".$temps_fin_estimation;
	echo $req;
	$result = mysqli_query($connexion, $req); 
	$temps_precedent=999999;
	$long_precedent=0;
	$lat_precedent=0;
	
	while ($row = $result->fetch_array(MYSQLI_ASSOC)) {	
		if ($row["timestamp"]<$temps_precedent){
			echo $row["timestamp"];
			$temps_precedent=$row["timestamp"];
			$long_precedent=$row["longitude"];
			$lat_precedent=$row["latitude"];

		}
	}	
	
	$req = "SELECT longitude,latitude,timestamp FROM data_gps WHERE `id_phone`=".$id_phone." AND  timestamp>".$temps_precedent." AND timestamp<=".$temps_fin_estimation."  ORDER BY timestamp";
	
	$result = mysqli_query($connexion, $req); 
	
	$L=[];
	$temps_trajet_detecte=[];
	$i=0;
	while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
			$delta_temps=$row["timestamp"]-$temps_precedent;
			$distance=distance($row["latitude"],$lat_precedent,$row["longitude"],$long_precedent);
			$vitesse=$distance/$delta_temps;
			echo "<br> viteseeeeeeeeeeeeeeeeeeeeee".$vitesse;

			$temps_precedent=$row["timestamp"];
			$long_precedent=$row["longitude"];
			$lat_precedent=$row["latitude"];
			
			if ($vitesse>0.5){
				$L[]=$vitesse;
				echo "<br>".$L[0];
				$temps_trajet_detecte[]=$row["timestamp"];

			}
			else {
				$vitesse_moyenne=array_sum($L)/count($L);
				$timestamp_debut=min($temps_trajet_detecte);
				$timestamp_fin=max($temps_trajet_detecte);
				echo "<br>".$vitesse_moyenne;
				########################################################
				//$req="INSERT INTO `sous_trajets_detectés`( `id_trajet_detecte`, `timestamp_debut`, `timestamp_fin`, `id_moyen_estime`) VALUES (".$i.",".$timestamp_debut.",". $timestamp_fin.","$vitesse_moyenne.")";
				$i++;
				$L=[];
				$temps_trajet_detecte=[];


				}
		}
}



function distance($lat1,$lat2,$long1,$long2){
	echo "coucou";
	$delta_lat=deg2rad($lat2)-deg2rad($lat1);
	$delta_long=deg2rad($long2)-deg2rad($long1);

	$a=sin($delta_lat/2)**2+cos($lat1)*cos($lat2)*sin($delta_long/2)**2;

	$c=2*asin(sqrt($a));

	$distance=6371000*$c;
	echo "distance : ".$distance;
	return $distance;

}
?>
