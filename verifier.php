<?php
session_start();
require "inc/bdd.php";

$identifiant = $_POST["identifiant"];

$requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$utilisateur = $requete->fetch();

if ($utilisateur && password_verify($_POST["mot_de_passe"], $utilisateur["mot_de_passe"])) {
    $_SESSION["id"] = $utilisateur["id"];
    $_SESSION["prenom"] = $utilisateur["prenom"];
    $_SESSION["nom"] = $utilisateur["nom"];
    $_SESSION["service"] = $utilisateur["service"];
    $_SESSION["role"] = $utilisateur["role"];
    header("Location: espace.php");
    exit;
}

echo "Identifiant ou mot de passe incorrect.";
echo "<br><a href='mon-espace.php'>Réessayer</a>"; 