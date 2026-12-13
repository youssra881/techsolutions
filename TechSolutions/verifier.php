<?php // Début du code PHP
// NOTE : Traitement de la connexion (pas de HTML).
//        Cherche l'identifiant en base, compare le mot de passe avec l'empreinte (password_verify),
//        puis range les infos de l'utilisateur en session et redirige vers espace.php. Sinon : message d'erreur.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/bdd.php"; // Charge la connexion à la base

$identifiant = $_POST["identifiant"]; // Récupère la valeur envoyée par le formulaire

$requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?"); // Prépare une lecture en base (? = valeur à venir)
$requete->execute([$identifiant]); // Lance la requête avec les valeurs
$utilisateur = $requete->fetch(); // Récupère la ligne trouvée

if ($utilisateur && password_verify($_POST["mot_de_passe"], $utilisateur["mot_de_passe"])) { // Si le compte existe et le mot de passe est bon
    $_SESSION["id"] = $utilisateur["id"]; // Mémorise la valeur en session
    $_SESSION["prenom"] = $utilisateur["prenom"]; // Mémorise la valeur en session
    $_SESSION["nom"] = $utilisateur["nom"]; // Mémorise la valeur en session
    $_SESSION["service"] = $utilisateur["service"]; // Mémorise la valeur en session
    $_SESSION["role"] = $utilisateur["role"]; // Mémorise la valeur en session
    header("Location: espace.php"); // Redirige vers une autre page
    exit; // Arrête le script
} // Fin de la condition

echo "Identifiant ou mot de passe incorrect."; // Affiche un message
echo "<br><a href='mon-espace.php'>Réessayer</a>"; // Affiche un message