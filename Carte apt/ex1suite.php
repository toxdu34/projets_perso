<html>
<body>
<font size="2" face="Arial">Voici un résumé de votre commande<br></font>
<?php
if(isset($_POST['NomPrenom'])){
    $NomPrenom=$_POST['NomPrenom'];
    echo "Votre Nom Prénom :".$NomPrenom."<br>";
}
if(isset($_POST['Mail'])){
    $Mail=$_POST['Mail'];
    echo "votre mail : $Mail <br>";

}
if(isset($_POST['Date_arrivee'])){
    $DateArrivée=$_POST['Date_arrivee'];
    echo "Vous arrivez le : $DateArrivée ";
}
if(isset($_POST['Date_depart'])){
    $DateDepart=$_POST['Date_depart'];
    echo " et partez le $DateDepart";
}
if(isset($_POST['chambre'])){
    $chambre=$_POST['chambre'];
    echo " vous avez choisi la chmabre $chambre ";
}
if(isset($_POST['nb'])){
    $nb=$_POST['nb'];
    echo "<br> Enfin vous serez $nb personnes";
}
$date_actuelle = date('Y-m-d');
if ($DateArrivée<$date_actuelle){
    echo "<br><br>La date d'arrivée est avant aujourd'hui ! Veuillez en choisir une autre -> ";
    echo '<a href="ex1.php">retour à la page d\'accueil</a>';
}

if ($DateArrivée>$DateDepart){
    echo "<br>La date d'arrivée est après la date de départ. Choissiez en un autre -> ";
    echo '<a href="ex1.php">retour à la page d\'accueil</a>';
}
    $prix= array("Coloc"=>100,"T1"=>50,"T2"=>90,"Tcon"=>666);
    echo $nb;
    echo $chambre;
    echo $prix["$chambre"];
    $prixtot=$nb*$prix["$chambre"];
    echo "<br>Vous devez payer : $prixtot euros."


?>
