<?php // Début du code PHP
// NOTE : Garde : renvoie vers la page de connexion si personne n'est connecté.
// À inclure juste après session_start() : page réservée aux personnes connectées
if (!isset($_SESSION["id"])) { // Si personne n'est connecté
    header("Location: mon-espace.php"); // Redirige vers une autre page
    exit; // Arrête le script
} // Fin de la condition