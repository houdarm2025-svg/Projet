<?php
session_start();
include 'db_connect.php';

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM projets WHERE id=:id");
$stmt->execute([':id'=>$id]);
$projet = $stmt->fetch(PDO::FETCH_ASSOC);

$allTechs = $pdo->query("SELECT id, nom FROM technologies")->fetchAll(PDO::FETCH_ASSOC);


$currentTechs = $pdo->prepare("SELECT technologie_id FROM projet_technologie WHERE projet_id=:id");
$currentTechs->execute([':id'=>$id]);
$currentTechs = $currentTechs->fetchAll(PDO::FETCH_COLUMN);

if($_SERVER['REQUEST_METHOD']==='POST'){
    $titre = $_POST['titre'];
    $type = $_POST['type_projet'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $desc = $_POST['description'];
    $tech_ids = $_POST['technologies'] ?? [];

    $pdo->prepare("UPDATE projets SET titre=:titre,type_projet=:type,date_debut=:debut,date_fin=:fin,description=:desc WHERE id=:id")
        ->execute([':titre'=>$titre, ':type'=>$type, ':debut'=>$date_debut, ':fin'=>$date_fin, ':desc'=>$desc, ':id'=>$id]);

    $pdo->prepare("DELETE FROM projet_technologie WHERE projet_id=:id")->execute([':id'=>$id]);

    foreach($tech_ids as $tid){
        $pdo->prepare("INSERT INTO projet_technologie (projet_id, technologie_id) VALUES (:pid,:tid)")
            ->execute([':pid'=>$id, ':tid'=>$tid]);
    }

    echo "<p>Projet modifié ! <a href='liste_projets.php'>Voir la liste</a></p>";
}
?>

<h2>Modifier le projet</h2>
<form method="post">
    Titre : <input type="text" name="titre" value="<?= htmlspecialchars($projet['titre']) ?>" required><br>
    Type : <input type="text" name="type_projet" value="<?= htmlspecialchars($projet['type_projet']) ?>" required><br>
    Date début : <input type="date" name="date_debut" value="<?= $projet['date_debut'] ?>" required><br>
    Date fin : <input type="date" name="date_fin" value="<?= $projet['date_fin'] ?>" required><br>
    Description : <textarea name="description"><?= htmlspecialchars($projet['description']) ?></textarea><br>
    Technologies : <br>
    <?php foreach($allTechs as $t): ?>
        <input type="checkbox" name="technologies[]" value="<?= $t['id'] ?>" <?= in_array($t['id'],$currentTechs)?'checked':'' ?>> <?= htmlspecialchars($t['nom']) ?><br>
    <?php endforeach; ?>
    <button type="submit">Enregistrer</button>
</form>
