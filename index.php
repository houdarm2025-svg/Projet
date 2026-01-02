<?php

//session_start();
//if (!isset($_SESSION['user_id'])) {
 //   header("Location: login.php");
 //   exit();
//}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Gestion des Projets</h1>
    <ul>
        <li><a href="developpeurs/liste_developpeurs.php">Liste des développeurs</a></li>
        <li><a href="developpeurs/ajout_developpeur.php">Ajouter un développeur</a></li>
        <li><a href="technologies/liste_technologie.php">Liste des technologies</a></li>
        <li><a href="technologies/ajout_technologie.php">Ajouter une technologie</a></li>
        <li><a href="projets/liste_projets.php">Liste des projets</a></li>
        <li><a href="projets/ajout_projet.php">Ajouter un projet</a></li>
        <li><a href="affectations/liste_affectations.php">Liste des affectations</a></li>
        <li><a href="affectations/ajout_affectation.php">Ajouter une affectation</a></li>
        <li><a href="logout.php">Déconnexion</a></li>
    </ul>

</body>
</html>