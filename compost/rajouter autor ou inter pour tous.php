<?php
// Autorise l'origine (remplace * par ton domaine en production)
header("Access-Control-Allow-Origin: *");
// Autorise les méthodes HTTP
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
// Autorise les en-têtes personnalisés
header("Access-Control-Allow-Headers: Content-Type, Authorization");
// Autorise les requêtes avec credentials (si tu utilises des cookies/sessions)
header("Access-Control-Allow-Credentials: true");


ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json'); // Indique que la réponse sera du JSON

// Paramètres de connexion
$URL = "localhost";
$password = "Sa****";
$db_name = "Composmart";
$user = "scott";

//$URL = "82.165.255.26:3306";
//$password = "Ca****";
//$db_name = "site_p_s_d_a";
//$user = "admin";

// Connexion à la base de données
$connexion = mysqli_connect($URL, $user, $password, $db_name);

if (mysqli_connect_errno()) {
    // En cas d'erreur, retourne un JSON avec l'erreur
    echo json_encode(["error" => "Failed to connect to MySQL: " . mysqli_connect_error()]);
    exit();
}


// Initialise la réponse par défaut

$liste_compost = [];
$req = "SELECT id FROM composts";
$result = mysqli_query($connexion, $req);
while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
    $liste_liens[] = ["id" => $row["id"]];
}
$response = $liste_liens;
$elt=6;
$ref=0;
    forEach($response as $items){
        $id=$items["id"];
    $req1 = "insert into regles(id_compost, id_element,autorise) values (?,?,?)";
    $stmt = mysqli_prepare($connexion, $req1);
    if (!$stmt) {
        die("Erreur de préparation : " . $connexion->error);
    }
    $stmt->bind_param("iii", $id, $elt, $ref);
// Exécution
    if ($stmt->execute()) {
        // Commit si tout va bien
        $connexion->commit();
        echo "<br>Insertion réussie<br>";
    } else {
        // Rollback en cas d’erreur
        $connexion->rollback();
        echo "Erreur d'insertion : " . $stmt->error;
    }}


// Ferme la connexion
    mysqli_close($connexion);

// Retourne la réponse en JSON
    echo json_encode($response);
    ?>