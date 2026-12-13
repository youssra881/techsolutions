<?php // Début du code PHP
// NOTE : Traitement du formulaire de contact (pas de HTML).
//        Enregistre le message dans la table messages (requête préparée contre l'injection SQL).
require "inc/bdd.php"; // Charge la connexion à la base

$nom = $_POST["nom"]; // Récupère la valeur envoyée par le formulaire
$email = $_POST["email"]; // Récupère la valeur envoyée par le formulaire
$message = $_POST["message"]; // Récupère la valeur envoyée par le formulaire

$requete = $pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)"); // Prépare un ajout en base
$requete->execute([$nom, $email, $message]); // Lance la requête avec les valeurs

echo "Merci " . htmlspecialchars($nom) . ", votre message a bien été envoyé."; // Affiche un message
echo "<br><a href='contact.php'>Retour</a>"; // Affiche un message