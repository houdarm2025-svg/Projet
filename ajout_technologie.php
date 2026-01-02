<?php
session_start();
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO technologies (nom, description) VALUES (:nom, :description)");
    $stmt->execute([':nom'=>$nom, ':description'=>$desc]);

    echo "<p>Technologie ajoutée ! <a href='liste_technologie.php'>Voir la liste</a></p>";
}
?>

<h2>Ajouter une technologie</h2>
<form method="post">
    Nom : <input type="text" name="nom" required><br>
    Description : <textarea name="description"></textarea><br>
    <button type="submit">Enregistrer</button>
</form>
