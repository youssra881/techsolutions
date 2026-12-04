<?php
require "inc/bdd.php";

$nom = $_POST["nom"];
$email = $_POST["email"];
$message = $_POST["message"];

$requete = $pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
$requete->execute([$nom, $email, $message]);

echo "Merci " . htmlspecialchars($nom) . ", votre message a bien été envoyé.";
echo "<br><a href='contact.php'>Retour</a>"; 