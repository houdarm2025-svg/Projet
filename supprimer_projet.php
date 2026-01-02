<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
include 'db_connect.php';

$id = $_GET['id']; 

if(isset($_POST['oui'])){
    $stmt1 = $pdo->prepare("DELETE FROM affections WHERE projet_id = ?");
    $stmt1->execute([$id]);

    $stmt2 = $pdo->prepare("DELETE FROM projet_technologie WHERE projet_id = ?");
    $stmt2->execute([$id]);

    $stmt3 = $pdo->prepare("DELETE FROM projets WHERE id = ?");
    $stmt3->execute([$id]);

    echo "Projet supprimé ! <a href='liste_projets.php'>Retour</a>";
    exit;
}
?>

<h2>Confirmer la suppression du projet</h2>
<form method="post">
    <button type="submit" name="oui">Oui</button>
    <a href="liste_projets.php">Annuler</a>
</form>

</body>
</html>