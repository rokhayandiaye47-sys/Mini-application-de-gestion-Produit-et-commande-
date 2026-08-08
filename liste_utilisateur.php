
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
               <th>EMAIL</th>
               <th>PASSWORD</th>
               <th>ROLE</th>
            <th>ACTION</th>

            
            </tr>

        </thead>
        <tbody>
            <?php
                require_once("inscription.php");
                $conn = connect();
                if($conn){
                    $sql = "SELECT * FROM utilisateur";
                    $stm = $conn->query($sql);
                    $utilisateur = $stm->fetchAll();
                    foreach ($utilisateur as $ut) {
                        ?>
                        <tr>
                         <td><?php echo $ut["id"]?></td>
                        <td><?php echo $ut["username"]?></td>
                         <td><?php echo $ut["email"]?></td>
                        <td><?php echo $ut["password"]?></td>
                         <td><?php echo $ut["role"]?></td>
                <td>
                <button class="affiche"><a href="inscription_admin.php?idc=<?php echo $ut["id"]; ?>">Supprimer</a></button>
                <button class="affiche1"><a href="modifier_utilisateur.php?idcs=<?php echo $ut["id"]; ?>">Modifier</a></button>  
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