<?php
session_start();

unset($_SESSION["utilisateur_connecte"]);

session_destroy();

header("Location: accueil.php");

?>