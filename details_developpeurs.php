<?php
include "db_connect.php";
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM developpeurs WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


$stmtt = $pdo->prepare("SELECT * FROM projets WHERE developpeur_id = :id");
$stmtt->execute([':id' => $id]);
$projets = $stmtt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du développeur</title>
</head>
<body>
<?php if ($user): ?>
    <span><?= $user['nom'] ?></span><br>
    <span><?= $user['email'] ?></span><br>
    <span><?= $user['image'] ?></span><br>
    <span><?= $user['date_creation'] ?></span><br>
<?php else: ?>
    <p>Développeur introuvable.</p>
<?php endif; ?>

<h3>Projets :</h3>
<?php if ($projets): ?>
    <?php foreach ($projets as $p): ?>
        <span><?= $p['titre'] ?></span><br>
        <span><?= $p['description'] ?></span><br>
        <span><?= $p['type_projet'] ?></span><br>
        <span><?= $p['date_debut'] ?></span><br>
        <span><?= $p['date_fin'] ?></span><br>
        <span><?= $p['statut'] ?></span><br>
    <?php endforeach; ?>
<?php else: ?>
    <p>Pas de projets pour ce développeur.</p>
<?php endif; ?>
<button>Retour</button>
<button>Modifier</button>
<button>Supprimer</button>
</body>
</html>
