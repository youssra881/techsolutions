<?php // Début du code PHP
// NOTE : Traitement de ajouter.php (administrateur) : vérifie que l'identifiant est libre,
//        hache le mot de passe (password_hash) et crée le compte.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-admin.php"; // Page réservée à l'administrateur
require "inc/bdd.php"; // Charge la connexion à la base

// 1. Récupérer ce que l'administrateur a tapé dans le formulaire
$prenom = $_POST["prenom"]; // Récupère la valeur envoyée par le formulaire
$nom = $_POST["nom"]; // Récupère la valeur envoyée par le formulaire
$service = $_POST["service"]; // Récupère la valeur envoyée par le formulaire
$identifiant = $_POST["identifiant"]; // Récupère la valeur envoyée par le formulaire
$mot_de_passe = $_POST["mot_de_passe"]; // Récupère la valeur envoyée par le formulaire
$role = $_POST["role"]; // Récupère la valeur envoyée par le formulaire

// 2. Cet identifiant est-il déjà pris ?
$requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?"); // Prépare une lecture en base (? = valeur à venir)
$requete->execute([$identifiant]); // Lance la requête avec les valeurs
$existant = $requete->fetch(); // Récupère la ligne trouvée

// 3. S'il est libre : on range le compte, avec l'empreinte du mot de passe, et on revient à la liste
if (!$existant) { // Si l'identifiant est libre
    $empreinte = password_hash($mot_de_passe, PASSWORD_DEFAULT); // Transforme le mot de passe en empreinte
    $requete = $pdo->prepare("INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, role) VALUES (?, ?, ?, ?, ?, ?)"); // Prépare un ajout en base
    $requete->execute([$identifiant, $empreinte, $prenom, $nom, $service, $role]); // Lance la requête avec les valeurs
    header("Location: utilisateurs.php"); // Redirige vers une autre page
    exit; // Arrête le script
} // Fin de la condition

echo "Cet identifiant est déjà utilisé : le compte n'a pas été créé."; // Affiche un message
echo "<br><a href='ajouter.php'>Recommencer</a>"; // Affiche un message
