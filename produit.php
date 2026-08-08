<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.css">
</head>
<body>
    <h1>GESTION DE PRODUITS</h1>
    
    <div class="ajout" >
<form action="traitement_produit.php" method="post">
  
<h1>PRODUIT</h1>
<label for="">NAME</label>
<input type="text" name="nom" required><br><br>
<label for="">DESCRIPTION</label>
<input type="text" name="description" required><br><br>
<label for="">PRIX</label>
<input type="number" name="prix" required><br><br>
<label for="">QUANTITE</label>
<input type="number" name="quantite" required><br><br>
<label for="">CATEGORIE_ID</label>
<input type="number" name="categorie" required><br><br>
<label for="">CREATED_AT</label>
<input type="date" name="created" required><br><br>
<label for="">UPDATED_AT</label>
<input type="date" name="updated" required><br><br>
<button type="submit" name="ajouter">AJOUTER</button>
</form>
    </div>
</body>
</html>