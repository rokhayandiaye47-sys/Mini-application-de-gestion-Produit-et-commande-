
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.css">
</head>
<body>

<div class="liste">
   <table border="5" >
        <thead>
            <tr>
        
                  <th>ID</th>
                <th>NAME</th>
                <th>DESCRIPTION</th>
                <th>PRIX</th>
                <th>QUANTITE</th> 
                <th>CATEGORIE_ID</th>          
                <th>ACTION</th>
            </tr>

        </thead>
        <tbody>
            <?php
                require_once("traitement_produit.php");
                $conn = openConnexion();
                if($conn){
                    $sql = "SELECT * FROM produit";
                    $stm = $conn->query($sql);
                    $produit = $stm->fetchAll();
                    foreach ($produit as $pt) {
                        ?>
                        <tr>
                       <td><?php echo $pt["id"]?></td>
                        <td><?php echo $pt["name"]?></td>
                        <td><?php echo $pt["description"]?></td>
                        <td><?php echo $pt["prix"]?></td>
                        <td><?php echo $pt["quantite"]?></td>
                        <td><?php echo $pt["categorie_id"]?></td>
                    
                        <td>
                <button class="affiche"><a href="traitement_produit.php?ids=<?php echo $pt["id"]; ?>">Supprimer</a></button>
                <button class="affiche1"><a href="modifier_produit.php?idm=<?php echo $pt["id"]; ?>">Modifier</a></button>  
                        </td>
                        </tr>       
            
                <?php
                    }
                }else{
                    echo "Erreur avec la base";
                }
            ?>
        </tbody>
    </table>  


    </div>
</body>
</html>