<?php
session_start();
    $host="localhost";
    $username="root";
    $dbname="gestion_projets";
    $password="";

    try{
        
    $pdo =new PDO("mysql:host=$host;dbname=$dbname;charset",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); 
    echo "connexion réussi";
    }
    catch (PDOException $e){
        echo "Erreur" .$e->getMessage();
    }
   
  
    if (isset($_POST['save'])){
        $user = $_POST['user'];
        $password = $_POST['password'];
        $sql = " select * from developpeurs where  email='$user' and mot_de_passe='$password' ";
         $stmt = $pdo->prepare($sql);
        $stmt->execute();
      $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $_SESSION['user']=$user;
        header("Location: index.php");
        exit;
    } else {
        echo "Username ou mot de passe incorrect";
    }
    }
?>

<form method="post">
    <table>
        <tr>
            <td><label for="">Username :</label></td>
            <td><input type="text" name="user" id=""></td>
        </tr>
        <tr>
            <td><label for="">Password</label></td>
            <td><input type="text" name="password" id=""></td>
        </tr>
        <tr>
            <td>
                <button type="submit" name="save">
                    Ajouter
                </button>
            </td>
        </tr>
    </table>
</form>