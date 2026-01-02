<?php
session_start();
include 'db_connect.php';

$filtreNom = isset($_GET['nom']) ? $_GET['nom'] : '';
$filtreProjet = isset($_GET['projet_id']) ? $_GET['projet_id'] : '';

$projetsStmt = $pdo->query("SELECT id, titre FROM projets");
$projets = $projetsStmt->fetchAll(PDO::FETCH_ASSOC);


$sql = "SELECT d.id, d.nom, d.specialite, 
               COUNT(a.projet_id) AS nb_projets
        FROM developpeurs d
        LEFT JOIN affections a ON d.id = a.developpeur_id
        LEFT JOIN projets p ON a.projet_id = p.id
        WHERE 1";

$params = [];


if (!empty($filtreNom)) {
    $sql .= " AND d.nom LIKE :nom";
    $params[':nom'] = "%$filtreNom%";
}

if (!empty($filtreProjet)) {
    $sql .= " AND p.id = :projet_id";
    $params[':projet_id'] = $filtreProjet;
}

$sql .= " GROUP BY d.id ORDER BY d.nom ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$developpeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des développeurs</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        form { margin-bottom: 20px; }
        a { text-decoration: none; color: blue; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<h2>Liste des développeurs</h2>

<form method="get">
    Nom : <input type="text" name="nom" value="<?= htmlspecialchars($filtreNom) ?>">
    Projet : 
    <select name="projet_id">
        <option value="">-- Tous les projets --</option>
        <?php foreach ($projets as $p): ?>
            <option value="<?= $p['id'] ?>" <?= ($p['id']==$filtreProjet) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['titre']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filtrer</button>
</form>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Spécialité</th>
            <th>Nombre de projets</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($developpeurs): ?>
            <?php foreach ($developpeurs as $key=>$value): ?>
                <tr>
                    <td><?= htmlspecialchars($value['nom']) ?></td>
                    <td><?= htmlspecialchars($value['specialite']) ?></td>
                    <td><?= $value['nb_projets'] ?></td>
                    <td>
                        <a href="details_developpeurs.php?id=<?= $value['id'] ?>">Détails</a> |
                        <a href="modifier_developpeur.php?id=<?= $value['id'] ?>">Modifier</a> |
                        <a href="supprimer_developpeur.php?id=<?= $value['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce développeur ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Aucun développeur trouvé.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</body>
</html>
