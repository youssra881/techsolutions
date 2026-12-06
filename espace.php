<?php
session_start();
require "inc/verif-connecte.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace</title>
    <link rel="stylesheet" href="css/style.css?v=2">
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main class="page-connexion">
      <h1>Bonjour <?php echo $_SESSION["prenom"] . " " . $_SESSION["nom"]; ?> !</h1>
      <p class="intro">Voici vos informations.</p>
      <div class="carte carte-connexion">
        <p>Service : <?php echo $_SESSION["service"]; ?></p>
        <p>Rôle : <?php echo $_SESSION["role"]; ?></p>

        <p><a href="modifier-profil.php">Modifier mes données</a></p>

        <?php if ($_SESSION["role"] == "admin") { ?>
          <p>Vous êtes administrateur du site.</p>
          <p><a href="utilisateurs.php">Gérer les utilisateurs</a></p>
          <p><a href="liste-messages.php">Voir les messages reçus</a></p>
          <p><a href="modifier-contenu.php">Modifier le texte de l'accueil</a></p>
        <?php } ?>

        <a class="bouton" href="deconnexion.php">Se déconnecter</a>
      </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>