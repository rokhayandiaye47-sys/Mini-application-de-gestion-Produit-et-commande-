<?php
require_once("traitement_produit.php");
$connect=openConnexion();
if($connect){
//Nombre de produits
require_once("traitement_categorie.php");
$sql="SELECT * FROM produit";
$stm=$connect->query($sql);
$produit=$stm->fetchAll();
$nbproduit=count($produit);
}
// Nombre de catégories
require_once("inscription.php");
$connect=open();
if($connect){
$sql="SELECT * FROM categorie";
$stm=$connect->query($sql);
$categorie=$stm->fetchAll();
$nbcategorie=count($categorie);
}
// Nombre d'utilisateurs
$connect=connect();
if($connect){
$sql="SELECT * FROM utilisateur";
$stm=$connect->query($sql);
$utilisateur=$stm->fetchAll();
$nbutilisateur=count($utilisateur);
}
//Nombre de produits par categorie
function verifproduits($idcategorie){
$connect=Connexion();
if($connect){
$sql="SELECT * FROM produit WHERE categorie_id=?";
$stm= $connect->prepare($sql);
$stm->execute([$idcategorie]);
return $stm->fetchAll();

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
  

      <div class="ajout1">
        <h3>INTERFACE_ADMIN </h3>
        </div>
            <button><a href="tableau_bord.php">RETOUR</a></button>

    <div class="liste">
<table border=5>
<tr>
    <th>Le nombre de produits</th>
    <th>Le nombre de categorie</th>
    <th>Le nombre d'utilisateurs</th>
</tr>

<tr>
    <td><?php echo $nbproduit?></td>
    <td><?php   echo $nbcategorie ?></td>
    <td><?php  echo $nbutilisateur  ?></td>

</tr>

</table>
    </div>
    
</body>
</html>