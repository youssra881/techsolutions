<?php
session_start();
require "inc/verif-connecte.php";
require "inc/bdd.php";

$prenom = $_POST["prenom"];
$nom = $_POST["nom"];

$requete = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ? WHERE id = ?");
$requete->execute([$prenom, $nom, $_SESSION["id"]]);

$_SESSION["prenom"] = $prenom;
$_SESSION["nom"] = $nom;

echo "Vos données ont bien été modifiées.";
echo "<br><a href='espace.php'>Retour à mon espace</a>";
