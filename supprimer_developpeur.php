<?php 
include "db_connect.php";
    
    $id = $_GET['id'];
    $sql = "select * from developpeurs where id='$id' ";
    $stmt=$pdo->query($sql);
    $user = $stmt->fetch(PDO::FETCH_BOTH);


        if (isset($_POST['delete'])){
            $sql = "delete from developpeurs where id='$id'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }
    ?>
    <form method="post">
        <input type="hidden"  value="<?php echo $user['id'] ?> ">
        <p>Voulez vous supprimer ?</p>
        <button name="delete">supprimer</button>
    </form>