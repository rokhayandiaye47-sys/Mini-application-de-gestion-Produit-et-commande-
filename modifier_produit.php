<?php
    require_once("traitement_produit.php");
    $produit=null;
if(isset($_GET["idm"])){
    $id=$_GET["idm"];
    $connect=openconnexion();
    if($connect){
$sql="SELECT * FROM produit WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
$produit=$stm->fetch();
    }else{
        echo "Erreur avec la base";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.css">

</head>
<body>
  <h1>MODIFICATION DE PRODUITS</h1>
  <div class="modifier">
   <form action="traitement_produit.php" method="post">
    <input type="hidden" name="id" value="<?php echo $produit["id"] ; ?>"><br><br>
    <label for="">NAME</label>
    <input type="text" name="nom"  value="<?php echo $produit["name"] ; ?>"required><br><br>
    <label for="">DESCRIPTION</label>
    <input type="text" name="description"  value="<?php echo $produit["description"] ; ?>"required><br><br>
    <label for="">PRIX </label>
    <input type="text" name="prix" value="<?php echo $produit["prix"] ; ?>"required><br><br>
    <label for="">QUANTITE: </label>
    <input type="text" name="quantite" value="<?php echo $produit["quantite"] ; ?>"required><br><br>
   
    <button type="submit" name="modify">MODIFIER</button>
</form>

  </div>
 
</body>
</html>