<?php
session_start();
include 'db_connect.php';

$techs = $pdo->query("SELECT id, nom FROM technologies")->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $titre = $_POST['titre'];
    $type = $_POST['type_projet'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $desc = $_POST['description'];
    $tech_ids = $_POST['technologies'] ?? [];

    $stmt = $pdo->prepare("INSERT INTO projets (titre,type_projet,date_debut,date_fin,description) 
                           VALUES (:titre,:type,:date_debut,:date_fin,:desc)");
    $stmt->execute([
        ':titre'=>$titre, ':type'=>$type, ':date_debut'=>$date_debut, 
        ':date_fin'=>$date_fin, ':desc'=>$desc
    ]);

    $projet_id = $pdo->lastInsertId();

    
    foreach($tech_ids as $tid){
        $pdo->prepare("INSERT INTO projet_technologie (projet_id, technologie_id) 
                      VALUES (:pid, :tid)")
            ->execute([':pid'=>$projet_id, ':tid'=>$tid]);
    }

    echo "<p>Projet ajouté ! <a href='liste_projets.php'>Voir la liste</a></p>";
}
?>

<h2>Ajouter un projet</h2>
<form method="post">
    Titre : <input type="text" name="titre" required><br>
    Type : <input type="text" name="type_projet" required><br>
    Date début : <input type="date" name="date_debut" required><br>
    Date fin : <input type="date" name="date_fin" required><br>
    Description : <textarea name="description"></textarea><br>
    Technologies : <br>
    <?php foreach($techs as $t): ?>
        <input type="checkbox" name="technologies[]" value="<?= $t['id'] ?>"> <?= htmlspecialchars($t['nom']) ?><br>
    <?php endforeach; ?>
    <button type="submit">Enregistrer</button>
</form>
