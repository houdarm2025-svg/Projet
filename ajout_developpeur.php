<?php
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $specialite = $_POST['specialite'];
    $role = $_POST['role'];
    $projet_id = $_POST['projet_id'] ?: null;
    $image = null;
    $stmt = $pdo->prepare("INSERT INTO developpeurs (nom, email, mot_de_passe, specialite, image) 
                           VALUES (:nom, :email, :mot_de_passe, :specialite, :image)");
    $stmt->execute([
        ':nom' => $nom,
        ':email' => $email,
        ':mot_de_passe' => $mot_de_passe,
        ':specialite' => $specialite,
        ':image' => $image
    ]);

    $dev_id = $pdo->lastInsertId();
    if ($projet_id && $role) {
        $stmt2 = $pdo->prepare("INSERT INTO affections (developpeur_id, projet_id, role) 
                                VALUES (:dev_id, :projet_id, :role)");
        $stmt2->execute([
            ':dev_id' => $dev_id,
            ':projet_id' => $projet_id,
            ':role' => $role
        ]);
    }

    echo "Développeur ajouté !";
}

$projets = $pdo->query("SELECT id, titre FROM projets")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Ajouter un développeur</h2>

<form method="post" enctype="multipart/form-data">
    Nom : <input type="text" name="nom" required><br>
    Email : <input type="email" name="email" required><br>
    Mot de passe : <input type="password" name="mot_de_passe" required><br>
    Spécialité : <input type="text" name="specialite"><br>
    Image : <input type="file" name="image"><br>
    Projet : 
    <select name="projet_id">
        <option value="">-- Aucun projet --</option>
        <?php foreach ($projets as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['titre']) ?></option>
        <?php endforeach; ?>
    </select><br>
    Rôle : <input type="text" name="role"><br>
    <button type="submit">Enregistrer</button>
</form>
