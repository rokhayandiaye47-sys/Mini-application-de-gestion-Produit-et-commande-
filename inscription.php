<?php
function connect(){
        $pdo=null;
        try {
        $user = "root";
        $pass = "";
        $serveur = "localhost";
        $bd = "gproduit";
        $pdo = new PDO("mysql:host=$serveur;dbname=$bd;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 
           
        return $pdo;
        } catch (\Throwable $th) {
            //throw $th;
        }
        return false;
    }

 function verifrole(){
    if(isset($_POST["role"]) && !empty($_POST["role"])){
    $role=$_POST["role"];
    if($role=="standard"){
        return 0;
    }else{
        return 1;
    }
 
 }else{
      header("location: utilisateur.php");
 }
 }
function verif(){
if(isset($_POST["password"])&&!empty($_POST["password"])){
 $motpass=$_POST["password"];
$password="/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@#!]).{8,}/";
        if(preg_match($password,$motpass)){

    return 0;
} else {
   return 1;
}
}else{
    header("location: utilisateur.php");
}
}
function verifemail(){
  if(isset($_POST["mail"]) && !empty($_POST["mail"])){
  $email=$_POST["mail"];
    $taillemail= strlen($email);
    $finemail= substr($email,$taillemail-4,10);
    if($finemail == ".com")
    {
        return 0;
    }else {
        return 1;
    }

}else{
    header("location:utilisateur.php");

}
}


if (isset($_POST["enregistrer"])) {
    $name= htmlspecialchars($_POST["nom"]);
       $mail= htmlspecialchars($_POST["mail"]);
    $pass= $_POST["password"];
    $role=$_POST["role"];

    if (verif() == 0 && verifemail() == 0 && verifrole()== 0) {
   $hash = password_hash($pass, PASSWORD_DEFAULT);
    $conn = connect();
    if($conn){
        $sql = "INSERT INTO utilisateur(username,email,password,role) VALUES (?,?,?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$name,$mail,$hash,$role]);
        header("location:interface_utilisateur.php");
    }
       
}else{
     header("location:utilisateur.php");
}

}

if(isset($_GET["ids"])){
    $id=$_GET["ids"];
    $connect=connect();
    if($connect){
$sql="DELETE FROM utilisateur WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location:liste_utilisateur.php");
    }else{
        echo "Erreur avec la base";
    }
}
if(isset($_POST["modifier"])){
$id=$_POST["id"];
    $nom=  htmlspecialchars($_POST["nom"]);
    $email = htmlspecialchars($_POST["mail"]);
    $pass= htmlspecialchars($_POST["password"]);
    $connect=connect();
    if($connect){
$sql="UPDATE utilisateur set username=?,email=?,password=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$nom,$email,$pass,$id]);
header("location:modifier_utilisateur.php");
    }else{
        echo "Erreur avec la base";
    }
}

?>