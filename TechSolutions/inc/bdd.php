<?php // Début du code PHP
// NOTE : Fichier inclus par les pages qui utilisent la base : crée l'objet $pdo (connexion MySQL).
// Connexion à la base de données techsolutions
$pdo = new PDO("mysql:host=localhost;dbname=techsolutions;charset=utf8mb4", "root", ""); // Se connecte à MySQL (base techsolutions)

// Les lignes lues dans la base seront rangées avec le nom des colonnes
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Résultats rangés par nom de colonne
