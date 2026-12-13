<?php // Début du code PHP
// NOTE : Garde : réservé à l'administrateur (sinon retour à l'espace personnel).
// À inclure juste après session_start() : page réservée à l'administrateur
require "inc/verif-connecte.php"; // Page réservée aux personnes connectées

if ($_SESSION["role"] != "admin") { // Si ce n'est pas un administrateur
    header("Location: espace.php"); // Redirige vers une autre page
    exit; // Arrête le script
} // Fin de la condition