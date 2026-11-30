<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL 5 ÉTOILES</title>
</head>
<body>
    <h1>Bonjour, merci de remplir ce questionnaire</h1>
    <form action="ex1suite.php" method="POST">
    <br>Votre nom et prénom : 
    <input name="NomPrenom" type="text"/>
    <br><br>Votre e-mail 
    <input name="Mail" type="text"/>
    <br><br>Votre date d'arrivée
    <input name="Date_arrivee" type="date"/>
    <br><br>Date de départ
    <input name="Date_depart" type="date"/>
    <br><br> Type de chambre : <br>
    <input type="radio" name="chambre" value="Coloc"/>Coloc (100e)<br/>
    <input type="radio" name="chambre" value="T1"/>T1<br/>
    <input type="radio" name="chambre" value="T2"/>T2<br/>
    <input type="radio" name="chambre" value="Tcon"/>Tcon<br/>
    <br>Nombre de personnes présentes : 
    <input name="nb" type="number"/>
    <br><br>

    <input name="valider" type="submit" value="Soumettre"/>


</form>
</body>
</html>