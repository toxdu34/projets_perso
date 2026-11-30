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
    echo json_encode(["error" => "Failed to connect to MySQL: " . mysqli_connect_error()]);
    exit();
}


// Initialise la réponse par défaut
//$response = ["error" => "Aucune action spécifiée"];
#######################################################################################
// RAJOUTER LES COMPOSTS DEPUIS OSM
if (isset($_POST['osm'])) {
    $osm = json_decode($_POST['osm'], true);
    $lon = (double)$osm['longitude'];
    $lat = (double)$osm['latitude'];
    $type = "Conteneur";
    $publique = "public";

    // 1. Requête pour vérifier s'il existe un point à moins de 20m (0.02 km)
    // 6371 est le rayon de la Terre eOSMn km.
    $sql_check = "SELECT id, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance FROM composts HAVING distance < 0.02  LIMIT 1";

    $stmt_check = mysqli_prepare($connexion, $sql_check);
    $stmt_check->bind_param("ddd", $lat, $lon, $lat);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    // 2. Si aucune ligne n'est retournée, le point est "nouveau" ou assez loin
    if ($result->num_rows == 0) {

        $sql_str = "INSERT INTO composts (longitude, latitude, type, publique) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connexion, $sql_str);

        if (!$stmt) {
            die("Erreur de préparation : " . $connexion->error);
        }

        $stmt->bind_param("ddss", $lon, $lat, $type, $publique);

        if ($stmt->execute()) {
            $connexion->commit();
            echo "<br>Insertion réussie (aucun point proche trouvé).<br>";
        } else {
            $connexion->rollback();
            echo "Erreur d'insertion : " . $stmt->error;
        }

    } else {
        echo "<br>Point trop proche (moins de 20m) d'un élément existant. Insertion annulée.<br>";
    }
}


#######################################################################################

// RAJOUTER LES COMPOSTS DEPUIS JSON
if (isset($_POST['donnees_json'])) {
    $donnees_json = json_decode($_POST['donnees_json'], true);
    $lon = $donnees_json['longitude'];
    $lat = $donnees_json['latitude'];
    $type = $donnees_json['type'];
    $publique = $donnees_json['public'];
    $gestion = $donnees_json['gestion'];
    $info_gestion = $donnees_json['info_gestion'];
    $mettre = $donnees_json['mettre'];
    $pas_mettre=$donnees_json['pas_mettre'];

    // 1. Requête pour vérifier s'il existe un point à moins de 20m (0.02 km)
    // 6371 est le rayon de la Terre en km.
    $sql_check = "SELECT id, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance FROM composts HAVING distance < 0.02  LIMIT 1";

    $stmt_check = mysqli_prepare($connexion, $sql_check);
    $stmt_check->bind_param("ddd", $lat, $lon, $lat);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    // 2. Si aucune ligne n'est retournée, le point est "nouveau" ou assez loin
    if ($result->num_rows == 0) {

        $sql_str = "INSERT INTO composts (longitude, latitude, type, publique, gestion, info_gestion) VALUES (?, ?, ?, ?,?,?)";
        $stmt = mysqli_prepare($connexion, $sql_str);

        if (!$stmt) {
            die("Erreur de préparation : " . $connexion->error);
        }

        $stmt->bind_param("ddssss", $lon, $lat, $type, $publique,$gestion, $info_gestion);

        if ($stmt->execute()) {
            $connexion->commit();
            $response= "<br>Insertion réussie (aucun point proche trouvé).<br>";
        } else {
            $connexion->rollback();
            echo "Erreur d'insertion : " . $stmt->error;
        }

        $req = "SELECT max(id) FROM composts";
        $result = mysqli_query($connexion, $req);
        $row = $result->fetch_array(MYSQLI_ASSOC);
        $id_actuel = $row["max(id)"] ?? null;
        echo $id_actuel;

        foreach ($mettre as $element) {
            echo $element." ; ";
            $sql_str = "INSERT INTO regles (id_compost,id_element,autorise) VALUES (?,(select id from elements where elements.nom=?) ,1)";
            $stmt = mysqli_prepare($connexion, $sql_str);
            if (!$stmt) {
                die("Erreur de préparation : " . $connexion->error);
            }
            $stmt->bind_param("is", $id_actuel, $element);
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
            echo $element;
            $sql_str = "INSERT INTO regles (id_compost,id_element,autorise) VALUES (?,(select id from elements where elements.nom=?) ,0)";
            $stmt = mysqli_prepare($connexion, $sql_str);
            if (!$stmt) {
                die("Erreur de préparation : " . $connexion->error);
            }
            $stmt->bind_param("is", $id_actuel, $element);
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


    } else {
        $response= "<br>Point trop proche (moins de 20m) d'un élément existant. Insertion annulée.<br>";
    }
}

#######################################################################################

elseif(isset($_POST['france'])){
$liste_compost = [];
$req = "SELECT * FROM composts";
$result = mysqli_query($connexion, $req);
while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
    $liste_liens[] = ["id" => $row["id"], "lon" => $row["longitude"], "lat" => $row["latitude"], "type" => $row["type"]];
}
$response = $liste_liens;

#######################################################################################
} elseif
(isset($_POST['autorinter'])){
$id_compost = $_POST['autorinter'];

// AUTORISÉ

$req = "SELECT nom FROM regles,elements where id_compost=$id_compost and id_element=elements.id and autorise=1";
$result = mysqli_query($connexion, $req);
if (mysqli_num_rows($result) > 0) {
    while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
        $liste_autor[] = $row["nom"];
    }
} else {
    $liste_autor = "";
}

// INTERDIT
//$inter = "";
$req = "SELECT nom FROM regles,elements where id_compost=$id_compost and id_element=elements.id and autorise=0";
$result = mysqli_query($connexion, $req);
if (mysqli_num_rows($result) > 0) {
    while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
        $liste_inter[] = $row["nom"];
    }
} else {
    $liste_inter = "";
}
// Le type
$req = "SELECT type,publique,gestion, info_gestion FROM composts where id=$id_compost";
$result = mysqli_query($connexion, $req);

while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
    $liste_donnes = ["type" => $row["type"], "acces" => $row["publique"], "gestion" => $row["gestion"], "info_gestion" => $row["info_gestion"]];
}

$response[] = ["autor" => $liste_autor, "inter" => $liste_inter, "donnees" => $liste_donnes];
}
//Le questionnaire pour modifier un compost
#######################################################################################
// Récupération des POST ET CHANGEMENT DES DONNÉES
elseif
(isset($_POST['type'])){

$id_compost = $_POST['id'];
$type = $_POST['type'] ?? '';
$acces = $_POST['acces'] ?? '';
$mettre = $_POST['mettre'] ?? [];
$pas_mettre = $_POST['pas_mettre'] ?? [];

// LE type et le publique
$sql_str = "update composts set type=?, publique=? where id=$id_compost";
$stmt = mysqli_prepare($connexion, $sql_str);
if (!$stmt) {
    die("Erreur de préparation : " . $connexion->error);
}
$stmt->bind_param("ss", $type, $acces);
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
// Autorisé et interdit

// Vérifier que pas 2 fois le même
foreach ($mettre as $m) {
    foreach ($pas_mettre as $p) {
        if ($m == $p) {
            die("&quot;	" . $m . "&quot; ne peut pas être à la fois autorisé et interdit");
        }
    }
}
#######################################################################################
// Tout enlever
$sql_str = "delete from regles where id_compost=$id_compost ";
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
    $stmt->bind_param("is", $id_compost, $element);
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
    $stmt->bind_param("is", $id_compost, $element);
// Exécution
    if ($stmt->execute()) {
        // Commit si tout va bien
        $connexion->commit();
        echo "<br>Insertion réussie<br>";
    } else {
        // Rollback en cas d’erreur
        $connexion->rollback();
        echo "Erreur d'insertion : " . $stmt->error;
    }};}
#######################################################################################
if (isset($_POST['lat_click']) && isset($_POST['lon_click'])) {
    $lon = $_POST['lon_click'];
    $lat = $_POST['lat_click'];
    $sql_str = "INSERT INTO composts (longitude,latitude) VALUES (?, ?)";
    $stmt = mysqli_prepare($connexion, $sql_str);
    if (!$stmt) {
        die("Erreur de préparation : " . $connexion->error);
    }
    $stmt->bind_param("dd", $lon, $lat);
// Exécution
    if ($stmt->execute()) {
        // Commit si tout va bien
        $connexion->commit();
        $req = "SELECT id FROM composts where latitude=" . $lat . "and longitude=" . $lon;
        $result = mysqli_query($connexion, $req);
        while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
            $response = $row["id"];

        }
    } else {
        // Rollback en cas d’erreur
        $connexion->rollback();
        echo "Erreur d'insertion : " . $stmt->error;
    }
}
#######################################################################################

if (isset($_POST['supprimer'])) {
    $id_compost = $_POST['supprimer'];

    $sql_str = "delete from regles where id_compost=$id_compost ";
    $stmt = mysqli_prepare($connexion, $sql_str);
    if (!$stmt) {
        die("Erreur de préparation : " . $connexion->error);
    }
    $result = mysqli_stmt_execute($stmt);
    if (!$result) {
        die("Erreur d'exécution : " . $stmt->error);
    }

    $sql_str = "delete from composts where id=$id_compost";
    $stmt = mysqli_prepare($connexion, $sql_str);
    if (!$stmt) {
        die("Erreur de préparation : " . $connexion->error);
    }
    $result = mysqli_stmt_execute($stmt);
    if (!$result) {
        die("Erreur d'exécution : " . $stmt->error);
    }
    $response = "Élements et compost supprimé";
}
// Ferme la connexion
mysqli_close($connexion);
//$response="coucou";
// Retourne la réponse en JSON
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>