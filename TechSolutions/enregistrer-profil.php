<?php // Début du code PHP
// NOTE : Traitement de modifier-profil.php (pas de HTML).
//        Met à jour prénom/nom en base pour l'utilisateur connecté, puis met la session à jour.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-connecte.php"; // Page réservée aux personnes connectées
require "inc/bdd.php"; // Charge la connexion à la base

$prenom = $_POST["prenom"]; // Récupère la valeur envoyée par le formulaire
$nom = $_POST["nom"]; // Récupère la valeur envoyée par le formulaire

$requete = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ? WHERE id = ?"); // Prépare une modification en base
$requete->execute([$prenom, $nom, $_SESSION["id"]]); // Lance la requête avec les valeurs

$_SESSION["prenom"] = $prenom; // Mémorise la valeur en session
$_SESSION["nom"] = $nom; // Mémorise la valeur en session

echo "Vos données ont bien été modifiées."; // Affiche un message
echo "<br><a href='espace.php'>Retour à mon espace</a>"; // Affiche un message
