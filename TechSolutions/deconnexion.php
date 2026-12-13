<?php // Début du code PHP
// NOTE : Déconnexion : détruit la session puis retourne à l'accueil.
session_start(); // Ouvre la session (mémoire de la connexion)
session_destroy(); // Efface la session (déconnexion)
header("Location: index.php"); // Redirige vers une autre page
exit; // Arrête le script