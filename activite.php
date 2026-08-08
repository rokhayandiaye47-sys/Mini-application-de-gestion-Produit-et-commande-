<?php

/* ----- Derniers utilisateurs inscrits ----- */
require_once("inscription_admin.php");
require_once("traitement_produit.php");
$connect=Connexion();
if($connect){
$sql1 = "SELECT * FROM utilisateur ORDER BY created_at DESC LIMIT 3";
    
$recent_utilisateur = $connect->query($sql1)->fetchAll(PDO::FETCH_ASSOC);

/* ----- Derniers produits ajoutés ----- */

$sql2 = "SELECT * FROM produit ORDER BY created_at DESC LIMIT 3";
       
$recent_Produits = $connect->query($sql2)->fetchAll(PDO::FETCH_ASSOC);

/* ----- Dernières catégories créées ----- */

$sql3 = "SELECT * FROM categorie ORDER BY created_at DESC LIMIT 3";
        
$recent_categorie = $connect->query($sql3)->fetchAll();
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
            <h2>ACTIVITE RECENTE</h2>
    <div class="liste">
<table border=5>
    <tr>
        <th>Derniers utilisateurs inscrits</th>
        <th>Derniers produits ajoutés</th>
        <th>Dernières catégories créées</th>
    </tr>
    <tr>
        <td>
            
                <?php foreach ($recent_utilisateur as $utilisateur): ?>
                   
                    <?php echo ($utilisateur["username"]) ?><br><br>
                      <?php echo($utilisateur["created_at"]) ?><br><br>
                <?php endforeach; ?>
            
        </td>
        <td>
        
                <?php foreach ($recent_Produits as $produit): ?>
                        <?php echo ($produit["name"]) ?><br><br>
                      <?php echo ($produit["created_at"]) ?> <br><br>     
                              <?php endforeach; ?>
            
        </td>
        <td>
            
                <?php foreach ($recent_categorie as $categorie): ?>
                 <?php echo ($categorie["name"]) ?><br><br>
                      <?php echo ($categorie["created_at"]) ?><br><br>
                    <?php endforeach; ?>
        
        </td>
    </tr>

</table>
    </div>
</body>
</html>
