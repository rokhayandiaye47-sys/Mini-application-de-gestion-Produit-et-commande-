<?php
    require_once("traitement_categorie.php");
    $produit=null;
if(isset($_GET["idc"])){
    $id=$_GET["idc"];
    $connect=open();
    if($connect){
$sql="SELECT * FROM categorie WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
$categorie=$stm->fetch();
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
   <form action="traitement_categorie.php" method="post">
    <input type="hidden" name="id" value="<?php echo $categorie["id"] ; ?>"><br><br>
     <label for="">NAME</label>
    <input type="text" name="nom"  value="<?php echo $categorie["name"] ; ?>"required><br><br>
    <label for="">DESCRIPTION</label>
    <input type="text" name="description"  value="<?php echo $categorie["description"] ; ?>"required><br><br>
     
    <button type="submit" name="modifier">MODIFIER</button>
</form>

  </div>
 
</body>
</html>