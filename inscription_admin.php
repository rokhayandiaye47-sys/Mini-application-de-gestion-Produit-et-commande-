<?php
function Connexion(){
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
    if(isset($_POST["role"])&&!empty($_POST["role"])){
    $role=$_POST["role"];
    if($role=="admin"){
        return 0;
    }else{
        return 1;
    }
 
 }else{
      headr("location: utilisateur_admin.php");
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
  header("location:utilisateur_admin.php");
 }

}
function verifemail(){
  if(isset($_POST["mail"])&&!empty($_POST["mail"])){
  $email=$_POST["mail"];
    $taillemail= strlen($email);
    $finemail= substr($email,$taillemail-10,10);
    if($finemail == "@gmail.com")
    {
        return 0;
    }else {
        return 1;
    }

}else{
    header("location:utilisateur_admin.php");

}
}


if (isset($_POST["enregistrer"])) {
    $name= htmlspecialchars($_POST["nom"]);
       $mail= htmlspecialchars($_POST["mail"]);
    $pass= $_POST["password"];
    $role=$_POST["role"];

    if (verif() == 0 && verifemail() == 0 && verifrole()== 0) {
   $hash = password_hash($pass, PASSWORD_DEFAULT);
    $conn = Connexion();
    if($conn){
        $sql = "INSERT INTO utilisateur(username,email,password,role) VALUES (?,?,?,?)";
        $stm = $conn->prepare($sql);
        $stm->execute([$name,$mail,$hash,$role]);
        header("location:tableau_bord.php");
    }
       
}else{
     header("location:utilisateur_admin.php");
}

}

if(isset($_GET["idc"])){
    $id=$_GET["idc"];
    $connect=Connexion();
    if($connect){
$sql="DELETE FROM utilisateur WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$id]);
header("location:tableau_bord.php");
    }else{
        echo "Erreur avec la base";
    }
}
if(isset($_POST["modifier"])){
$id=$_POST["id"];
    $nom=  htmlspecialchars($_POST["nom"]);
    $email = htmlspecialchars($_POST["mail"]);
    $pass= htmlspecialchars($_POST["password"]);
 
    $connect=Connexion();
    if($connect){
$sql="UPDATE utilisateur set username=?,email=?,password=? WHERE id=?";
$stm=$connect->prepare($sql);
$stm->execute([$nom,$email,$pass,$id]);
header("location:tableau_bord.php");

    }else{
        echo "Erreur avec la base";
    }
}

?>