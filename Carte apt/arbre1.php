<?php
// Acces a la base :
// $URL = "irioso.sql.free.fr" ;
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

    // Paramètres requête :
    $grp=2;
    $timestamp = time();

    // Récupération des dernières longitude/latitude :
    $row = recup_gps($timestamp,$connexion,$grp);
    $lat=$row['latitude'];
    $long=$row['longitude'];


    // Récupération des entrées du script :
    $json = file_get_contents('php://input');
    $obj = json_decode($json);
        $ess = $obj->essence;
        $circ = $obj->circonference;
        $mort = $obj -> mort;

    // Traduction de mort :
    if($mort='yes'){
        $mort==1;}
    elseif($mort=='no'){
        $mort=0;
    }

    // Affichage des paramètres :
    echo"<br>Paramètres :";
    echo"<br> - Groupe : ".$grp;
    echo"<br> - Timestamp : ".$timestamp;
    echo"<br> - Latitude : ".$lat;
    echo"<br> - Longitude : ".$long;
    echo"<br> - Essence : ".$ess;
    echo"<br> - Circonférence : ".$circ;
    echo"<br> - Mort : ".$mort."<br>";


    //REQUETE SQL :
    $req = "INSERT INTO observations_arbres (id_groupe,timestamp,latitude_estimee,longitude_estimee,essence,circonference,mort) VALUES (?,?,?,?,?,?,?)";	

    //Préparation de la requête :
    $stmt = mysqli_prepare($connexion,$req); 
    
    if(!$stmt){
        echo "<br>Erreur de préparation de la requête...<br>";
    }

    else{
        echo"<br>Succès de la préparation de la requête !<br>";
        mysqli_stmt_bind_param($stmt, "iiddsdi", $grp, $timestamp, $lat, $long, $ess, $circ,$mort);
        mysqli_stmt_execute($stmt);
    }


}
//Fermeture de la base :
mysqli_commit($connexion);
mysqli_close($connexion);


// Fonction pour récupérer les longitudes 
// et latitude à partir de timestamp :

function recup_gps($timestamp,$connexion,$grp){

    // Requête :
    $req = "SELECT latitude,longitude FROM data_gps WHERE id = (SELECT MAX(id) FROM data_gps WHERE timestamp = (SELECT MAX(timestamp) FROM data_gps WHERE timestamp <=".$timestamp." AND id_phone=".$grp."))";
    echo "<br>".$req."<br>";

    // Résultat de la requête :
    $result = mysqli_query($connexion, $req);

    //Récupération du résultat :
    $row = $result -> fetch_array(MYSQLI_ASSOC);
    return ($row);
}
?>