<?php
$servername="localhost";
$username="root";
$password="";
$dbname="gestion_projets";

try{
    $pdo = new PDO ("mysql:host=$servername;dbname=$dbname;charset=utf8",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Connexion reussie";
}catch(PDOException $e){
    echo "Erreur de connexion".$e->getMessage();
}
?>

