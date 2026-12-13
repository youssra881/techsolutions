<?php // Début du code PHP
// NOTE : Suppression d'un compte (administrateur) : traitement du bouton Supprimer de utilisateurs.php.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-admin.php"; // Page réservée à l'administrateur
require "inc/bdd.php"; // Charge la connexion à la base

// Le numéro (id) du compte à supprimer arrive par le formulaire caché
$id = $_POST["id"]; // Récupère la valeur envoyée par le formulaire

// L'administrateur ne peut pas supprimer son propre compte
if ($id != $_SESSION["id"]) { // Interdit de supprimer son propre compte
    $requete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?"); // Prépare une suppression en base
    $requete->execute([$id]); // Lance la requête avec les valeurs
} // Fin de la condition

// Retour à la liste, qui s'affiche sans le compte supprimé
header("Location: utilisateurs.php"); // Redirige vers une autre page
exit; // Arrête le script
