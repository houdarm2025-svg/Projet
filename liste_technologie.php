<?php
session_start();
include 'db_connect.php';

$sql = "SELECT t.id, t.nom, COUNT(pt.projet_id) as nb_projets
        FROM technologies t
        LEFT JOIN projet_technologie pt ON t.id = pt.technologie_id
        GROUP BY t.id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$techs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des technologies</h2>
<table border="1">
<tr>
    <th>Nom</th>
    <th>Nb projets</th>
    <th>Actions</th>
</tr>
<?php foreach($techs as $t): ?>
<tr>
    <td><?= $t['nom'] ?></td>
    <td><?= $t['nb_projets'] ?></td>
    <td>
        <a href="details_technologie.php?id=<?= $t['id'] ?>">Détails</a> |
        <a href="modifier_technologie.php?id=<?= $t['id'] ?>">Modifier</a> |
        <a href="supprimer_technologie.php?id=<?= $t['id'] ?>">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<br>
<a href="ajout_technologie.php">Ajouter une technologie</a>
