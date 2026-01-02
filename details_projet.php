<?php
session_start();
include 'db_connect.php';

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM projets WHERE id=:id");
$stmt->execute([':id'=>$id]);
$projet = $stmt->fetch(PDO::FETCH_ASSOC);


$devStmt = $pdo->prepare("
    SELECT d.nom, a.role, a.date_affectation
    FROM affections a
    JOIN developpeurs d ON a.developpeur_id = d.id
    WHERE a.projet_id = :id
");
$devStmt->execute([':id'=>$id]);
$devs = $devStmt->fetchAll(PDO::FETCH_ASSOC);

$techStmt = $pdo->prepare("
    SELECT t.nom
    FROM projet_technologie pt
    JOIN technologies t ON pt.technologie_id = t.id
    WHERE pt.projet_id = :id
");
$techStmt->execute([':id'=>$id]);
$techs = $techStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Détails du projet</h2>
<p><strong>Titre :</strong> <?= $projet['titre'] ?></p>
<p><strong>Description :</strong> <?= ($projet['description']) ?></p>
<p><strong>Type :</strong> <?= $projet['type_projet']?></p>
<p><strong>Statut :</strong> <?= $projet['statut'] ?></p>
<p><strong>Date début :</strong> <?= $projet['date_debut'] ?></p>
<p><strong>Date fin :</strong> <?= $projet['date_fin']?></p>

<h3>Technologies utilisées :</h3>
<?php if($techs): ?>
<ul>
<?php foreach($techs as $t): ?>
    <li><?= $t['nom'] ?></li>
<?php endforeach; ?>
</ul>
<?php else: ?>
<p>Aucune technologie associée.</p>
<?php endif; ?>

<h3>Développeurs affectés :</h3>
<?php if($devs): ?>
<table border="1">
<tr>
    <th>Nom</th>
    <th>Rôle</th>
    <th>Date d'affectation</th>
</tr>
<?php foreach($devs as $d): ?>
<tr>
    <td><?= $d['nom'] ?></td>
    <td><?= $d['role'] ?></td>
    <td><?= $d['date_affectation'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p>Aucun développeur affecté.</p>
<?php endif; ?>

<br>
<a href="liste_projets.php">Retour</a> |
<a href="modifier_projet.php?id=<?= $id ?>">Modifier</a> |
<a href="supprimer_projet.php?id=<?= $id ?>">Supprimer</a>
