<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$texte = $_POST["texte"];

$requete = $pdo->prepare("UPDATE contenu SET texte = ? WHERE cle = ?");
$requete->execute([$texte, "accueil_entreprise"]);

echo "Le texte de l'accueil a bien été modifié.";
echo "<br><a href='index.php'>Voir l'accueil</a>";
