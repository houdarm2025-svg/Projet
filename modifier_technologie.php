<?php
session_start();
include 'db_connect.php';

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM technologies WHERE id=:id");
$stmt->execute([':id'=>$id]);
$tech = $stmt->fetch(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'];
    $desc = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE technologies SET nom=:nom, description=:description WHERE id=:id");
    $stmt->execute([':nom'=>$nom, ':description'=>$desc, ':id'=>$id]);

    echo "<p>Technologie modifiée ! <a href='liste_technologie.php'>Voir la liste</a></p>";
}
?>

<h2>Modifier la technologie</h2>
<form method="post">
    Nom : <input type="text" name="nom" value="<?= $tech['nom'] ?>" required><br>
    Description : <textarea name="description"><?= $tech['description'] ?></textarea><br>
    <button type="submit">Enregistrer</button>
</form>
