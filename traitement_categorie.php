<?php

    function open(){
        $pdo=null;
        try {
        $user = "root";
        $pass = "";
        $serveur = "localhost";
        $bd = "gproduit";
        $pdo = new PDO("mysql:host=$serveur;dbname=$bd;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 
           
        return $pdo;
        } catch (\Throwable $th) {
            //throw $th;
        }
        return false;
    }



if(isset($_POST["ajouter"])){

    $name= htmlspecialchars($_POST["nom"]);
    $description=htmlspecialchars($_POST["description"]);
    $id=$_POST["id"];
  $created =$_POST["created"];
 $updated =$_POST["updated"];
    $conn = open();
    if($conn){
        $sql = "INSERT INTO categorie(id,name,description,created_at,updated_at) VALUES(?,?,?,?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$id,$name,$description,$created,$updated]);
        header("location:tableau_bord.php");
    }else{
        echo "erreur de connexion";
    }     
}  

if(isset($_GET['idcs']) && !empty($_GET['idcs'])){
    $idCategorie = $_GET['idcs'];

    $connect = open();

          $sqlProd = "DELETE FROM produit WHERE categorie_id = ?";
    $stmtProd = $connect->prepare($sqlProd);
    $stmtProd->execute([$idCategorie]);

    $sqlCat = "DELETE FROM categorie WHERE id = ?";
    $stmtCat = $connect->prepare($sqlCat);
    $stmtCat->execute([$idCategorie]);
    header("Location: tableau_bord.php");  
}


if(isset($_POST["modifier"])){
  $id= $_POST["id"];
    $name= htmlspecialchars($_POST["nom"]);
    $description=htmlspecialchars($_POST["description"]);
  $created =$_POST["created"];
 $updated =$_POST["updated"];

    $connect=open();
    if($connect){
$sql="UPDATE categorie set name=?,description=?,created_at=?,updated_at=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$name,$description,$created,$updated,$id]);
header("location: tableau_bord.php");
    }else{
        echo "Erreur avec la base";
    }
}
?>