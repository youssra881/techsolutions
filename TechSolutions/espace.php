<?php // Début du code PHP
// NOTE : Espace personnel (réservé aux personnes connectées).
//        Affiche les infos de la session ; les liens d'administration ne s'affichent que si le rôle est « admin ».
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-connecte.php"; // Page réservée aux personnes connectées
?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Mon espace</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main class="page-connexion"> <!-- Début du contenu principal -->
      <h1>Bonjour <?php echo htmlspecialchars($_SESSION["prenom"] . " " . $_SESSION["nom"]); ?> !</h1> <!-- Affiche le prénom et le nom de la personne connectée -->
      <p class="intro">Voici vos informations.</p> <!-- Phrase d'introduction -->
      <div class="carte carte-connexion"> <!-- Carte (bloc encadré) -->
        <p>Service : <?php echo htmlspecialchars($_SESSION["service"]); ?></p> <!-- Affiche le service (sécurisé) -->
        <p>Rôle : <?php echo htmlspecialchars($_SESSION["role"]); ?></p> <!-- Affiche le rôle (sécurisé) -->

        <p><a href="modifier-profil.php">Modifier mes données</a></p> <!-- Paragraphe -->

        <?php if ($_SESSION["role"] == "admin") { ?> <!-- Bloc visible seulement pour l'administrateur -->
          <p>Vous êtes administrateur du site.</p> <!-- Paragraphe -->
          <p><a href="utilisateurs.php">Gérer les utilisateurs</a></p> <!-- Paragraphe -->
          <p><a href="modifier-contenu.php">Modifier le texte de l'accueil</a></p> <!-- Paragraphe -->
        <?php } ?> <!-- Fin de la condition ou de la boucle PHP -->

        <a class="bouton" href="deconnexion.php">Se déconnecter</a> <!-- Lien en forme de bouton -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->