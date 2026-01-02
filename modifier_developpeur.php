<?php
include("db_connect.php");

$id = $_GET['id'];
$sql = "select * from developpeurs where id='$id' ";
$stmt=$pdo->query($sql);
$user = $stmt->fetch(PDO::FETCH_BOTH);
if (isset($_POST['s'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];
    $specialite = $_POST['specialite'];
    $date_creation=$_POST['date_creation'];
    $image = null;
    $sql = "update developpeurs set nom='$nom',email='$email',mot_de_passe='$mot_de_passe',specialite='$specialite',image='$image' ,date_creation='$date_creation' where id='$id'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
}

?>

<form method="post" >
    Nom : <input type="text" name="nom" required value="<?php echo $user['nom'] ?>" ><br>
    Email : <input type="email" name="email" required value="<?php echo $user['email'] ?>" ><br>
    Mot de passe : <input type="password" name="mot_de_passe" required  value="<?php echo $user['mot_de_passe'] ?>" ><br>
    Spécialité : <input type="text" name="specialite"  value="<?php echo $user['specialite'] ?>" ><br>
    Image : <input type="file" name="image"  value="<?php echo $user['image'] ?>" ><br>
    Date: <input type="date" name="date_creation" value="<?php echo $user['date_creation'] ?>" >
    <button type="submit" name="s">Modifier</button>
    <p></p>
</form>
