<?php // Début du code PHP
// NOTE : Traitement de modifier-contenu.php (administrateur) : met à jour le texte de l'accueil en base.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-admin.php"; // Page réservée à l'administrateur
require "inc/bdd.php"; // Charge la connexion à la base

$texte = $_POST["texte"]; // Récupère la valeur envoyée par le formulaire

$requete = $pdo->prepare("UPDATE contenu SET texte = ? WHERE cle = ?"); // Prépare une modification en base
$requete->execute([$texte, "accueil_entreprise"]); // Lance la requête avec les valeurs

echo "Le texte de l'accueil a bien été modifié."; // Affiche un message
echo "<br><a href='index.php'>Voir l'accueil</a>"; // Affiche un message
