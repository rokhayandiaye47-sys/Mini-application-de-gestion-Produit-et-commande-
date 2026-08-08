<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.css">
</head>
<body>

    <div class="ajout" >
<form action="traitement_categorie.php" method="post">
    <h1>CATEGORIE</h1>
    <label for="">ID</label>
<input type="number" name="id"  required><br><br>
<label for="">NAME</label>
<input type="text" name="nom" required><br><br>
<label for="">DESCRIPTION</label>
<input type="text" name="description" required><br><br>
<label for="">CREATED_AT</label>
<input type="date" name="created" required><br><br>
<label for="">UPDATED_AT</label>
<input type="date" name="updated" required><br><br>
<button type="submit" name="ajouter">AJOUTER</button>
</form>
    </div>
</body>
</html>