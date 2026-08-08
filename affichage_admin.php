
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
<h2>AFFICHAGE CATHALOGUE</h2>
    </div>
    <button><a href="tableau_bord.php">RETOUR</a></button>
    <h1>PRODUIT</h1>
<div class="liste">
   <table border="3">
        <thead>
            <tr>
        
                <th>ID</th>
                <th>NAME</th>
                <th>DESCRIPTION</th>
                <th>PRIX</th>
                <th>QUANTITE</th> 
                <th>CATEGORIE_ID</th>
              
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
    <h1>CATEGORIE</h1>
<div class="liste">
    <table border="3">
        <thead>
            <tr>
        
                <th>ID</th>
                <th>NAME</th>
               <th>DESCRIPTION</th>
        


            </tr>
        </thead>
        <tbody>
            <?php
                require_once("traitement_categorie.php");
                $conn = openConnexion();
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
  <h1>UTILISATEUR</h1>
<div class="liste">
    <table border="3">
        <thead>
            <tr>
        
                <th>ID</th>
                <th>USERNAME</th>
               <th>EMAIL</th>
         <th>PASSWORD</th>
         <th>ROLE</th>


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