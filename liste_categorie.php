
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
            <th>ACTION</th>
            </tr>

        </thead>
        <tbody>
            <?php
                require_once("traitement_categorie.php");
                $conn = open();
                if($conn){
                    $sql = "SELECT * FROM categorie";
                    $stm = $conn->query($sql);
                    $categorie = $stm->fetchAll();
                    foreach ($categorie as $ct) {
                        ?>
                        <tr>
                         <td><?php echo $ct["id"]?></td>
                        <td><?php echo $ct["name"]?></td>
                         <td><?php echo $ct["description"]?></td>
                          
                      
                        <td>
                <button class="affiche"><a href="traitement_categorie.php?idcs=<?php echo $ct["id"]; ?>">Supprimer</a></button>
                <button class="affiche1"><a href="modifier_categorie.php?idc=<?php echo $ct["id"]; ?>">Modifier</a></button>  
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