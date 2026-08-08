<?php

session_start();
include("inscription_admin.php");

if(isset($_POST["enregistrer"])){
    if(verif() == 0 && verifemail() == 0 && verifrole() == 0){

        $utilisateur = [
            "nom" => $_POST["nom"],
            "email" => $_POST["mail"],
            "role" => $_POST["role"],
            "password" => password_hash($_POST["password"], PASSWORD_DEFAULT)
        ];

        if(!isset($_SESSION["liste_utilisateur"])){
            $_SESSION["liste_utilisateur"] = [];
        }

        $_SESSION["liste_utilisateur"][] = $utilisateur;

    
        $_SESSION["utilisateur_connecte"] = $utilisateur;

        header("location: tableau_bord.php");
        
    } else {
        header("location: compte.php");
        
    }
}
?>