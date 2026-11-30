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
$response = [];

// Connexion à la base de données
$connexion = mysqli_connect($URL, $user, $password, $db_name);

if (mysqli_connect_errno()) {
    // En cas d'erreur, retourne un JSON avec l'erreur
    echo ["error" => "Failed to connect to MySQL: " . mysqli_connect_error()];
    exit();
}


// Initialise la réponse par défaut
//$response = ["error" => "Aucune action spécifiée"];

// RAJOUTER LES COMPOSTS DEPUIS OSM
$type="Conteneur";
$acces="privé";
$gestion="sictom pezenas agde";
$info_gestion="https://www.sictom-pezenas-agde.fr/le-tri-mode-demploi/les-biodechets/";
$mettre=["reste de repas", "essuie-tout"];
$pas_mettre=["huile"];
$liste = [17283, 17336, 17282, 17291 ,17715, 17209, 17193, 17279, 17280, 17290, 17307, 17212, 17066, 17065,17064, 16977, 16983, 16979,17716];
foreach ($liste as $id) {
    $sql_str = "update composts set type=?, publique=?, gestion=?,info_gestion=? where id=$id";
    $stmt = mysqli_prepare($connexion, $sql_str);
    if (!$stmt) {
        die("Erreur de préparation : " . $connexion->error);
    }
    $stmt->bind_param("ssss", $type, $acces,$gestion,$info_gestion);
// Exécution
    if ($stmt->execute()) {
        // Commit si tout va bien
        $connexion->commit();
        $response = "changement fait pour " . $type . "et" . $acces;

    } else {
        // Rollback en cas d’erreur
        $connexion->rollback();
        echo "Erreur d'insertion : " . $stmt->error;
    }


    $sql_str = "delete from regles where id_compost=$id";
    $stmt = mysqli_prepare($connexion, $sql_str);
    if (!$stmt) {
        die("Erreur de préparation : " . $connexion->error);
    }
    $result = mysqli_stmt_execute($stmt);
    if (!$result) {
        die("Erreur d'exécution : " . $stmt->error);
    }
    // Mettre autorisé :
    foreach ($mettre as $element) {
        echo $element;
        $sql_str = "INSERT INTO regles (id_compost,id_element,autorise) VALUES (?,(select id from elements where elements.nom=?) ,1)";
        $stmt = mysqli_prepare($connexion, $sql_str);
        if (!$stmt) {
            die("Erreur de préparation : " . $connexion->error);
        }
        $stmt->bind_param("is", $id,$element );
// Exécution
        if ($stmt->execute()) {
            // Commit si tout va bien
            $connexion->commit();

        } else {
            // Rollback en cas d’erreur
            $connexion->rollback();
            echo "Erreur d'insertion : " . $stmt->error;
        }

    };

    foreach ($pas_mettre as $element) {

        $sql_str = "INSERT INTO regles (id_compost,id_element,autorise) VALUES (?,(select id from elements where elements.nom=?) ,0)";
        $stmt = mysqli_prepare($connexion, $sql_str);
        if (!$stmt) {
            die("Erreur de préparation : " . $connexion->error);
        }
        $stmt->bind_param("is", $id,$element );
// Exécution
        if ($stmt->execute()) {
            // Commit si tout va bien
            $connexion->commit();
            echo "<br>Insertion réussie<br>";
        } else {
            // Rollback en cas d’erreur
            $connexion->rollback();
            echo "Erreur d'insertion : " . $stmt->error;
        }

    }


}



?>


















