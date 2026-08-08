<?php
    function openConnexion(){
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
       $description= htmlspecialchars($_POST["description"]);
    $prix= $_POST["prix"];
    $quantite =$_POST["quantite"];
    $categorie= htmlspecialchars($_POST["categorie"]);
    $created =$_POST["created"];
 $updated =$_POST["updated"];

    $conn = openConnexion();
    if($conn){
        $sql = "INSERT INTO produit (name,description,prix,quantite,categorie_id,created_at,updated_at) VALUES (?,?,?,?,?,?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$name,$description,$prix,$quantite,$categorie,$created,$updated]);
        header("location: interface_utilisateur.php");
    }else{
        echo "erreur de connexion";
    }
}
if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $connect=openconnexion();
    if($connect){
$sql="DELETE FROM produit WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location: interface_utilisateur.php");
    }else{
        echo "Erreur avec la base";
    }
}
if(isset($_POST["modify"])){
 $id=$_POST["id"];
  $name= htmlspecialchars($_POST["nom"]);
       $description= htmlspecialchars($_POST["description"]);
    $prix= $_POST["prix"];
    $quantite =$_POST["quantite"];
    $categorie= htmlspecialchars($_POST["categorie"]);
 
    $connect=openconnexion();
    if($connect){
$sql="UPDATE produit set name=?,description=?,prix=?,quantite=?,categorie_id=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$name,$description,$prix,$quantite,$categorie,$id]);
header("location: interface_utilisateur.php");

    }else{
        echo "Erreur avec la base";
    }
}

?>