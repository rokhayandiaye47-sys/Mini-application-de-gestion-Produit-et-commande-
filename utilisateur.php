<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.php">
</head>
<body>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajout.css">
</head>
<body>
    <h1>S'INSCRIRE</h1>
     <div class="ajout">
    <form action="inscription.php" method="post">
    <label for="">ID</label>
    <input type="number" name="id" required><br><br>
        <label for="">USERNAME</label>
    <input type="text" name="nom" required><br><br>
        <label for="">EMAIL</label>
    <input type="email" name="mail" required>
    <p>Le login doit se terminer par .com</p>
        <label for="">PASSWORD</label>
    <input type="password" name="password" required>
    <p>8 caractères minimum:<br>chiffre, majuscule, minuscule <br> @ ou ! ou # </p>
    <label for="">ROLE</label>
    <select name="role" id="">
        <option value="">CHOISIR ROLE</option>
         <option value="standard">STANDARD</option>
        <option value="admin">ADMIN</option>
    </select><br><br>
    <button type="submit" name="enregistrer">SE CONNECTER</button> 

</div>
    </form>
</body>
</html>
</div>
</body>
</html>