<?php
session_start();
include 'db_connect.php';

$id = intval($_GET['id']);

if(isset($_POST['confirm'])){
  
    $pdo->prepare("DELETE FROM projet_technologie WHERE technologie_id=:id")->execute([':id'=>$id]);
    $pdo->prepare("DELETE FROM technologies WHERE id=:id")->execute([':id'=>$id]);

    echo "<p>Technologie supprimée ! <a href='liste_technologie.php'>Retour à la liste</a></p>";
    exit;
}
?>

<h2>Supprimer cette technologie ?</h2>
<form method="post">
    <button type="submit" name="confirm">Oui, supprimer</button>
    <a href="liste_technologie.php">Annuler</a>
</form>
