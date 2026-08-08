<?php
    require_once("inscription.php");
    $produit=null;
if(isset($_GET["idcs"])){
    $id=$_GET["idcs"];
    $connect=connect();
    if($connect){
$sql="SELECT * FROM utilisateur WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
$utilisateur=$stm->fetch();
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
       <h1>MODIFICATION UTILISATEUR</h1>
     <div class="ajout">
    <form action="inscription_admin.php" method="post">

    <input type="hidden" name="id" value="<?php echo $utilisateur["id"];   ?>" required><br><br>
        <label for="">USERNAME</label>
    <input type="text" name="nom" value="<?php echo $utilisateur["username"];   ?>"  required><br><br>
        <label for="">EMAIL</label>
    <input type="email" name="mail" value="<?php echo $utilisateur["email"];   ?>" required>
    <p>Le login doit se terminer par @gmail.com</p>
        <label for="">PASSWORD</label>
    <input type="password" name="password" value="<?php echo $utilisateur["password"];   ?>" required>
    <p>8 caractères minimum:<br>chiffre, majuscule, minuscule <br> @ ou ! ou # </p>
<button type="submit" name="modifier">MODIFIER</button>
</body>
</html>