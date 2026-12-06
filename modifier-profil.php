<?php
session_start();
require "inc/verif-connecte.php";
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mes données</title>
    <link rel="stylesheet" href="css/style.css?v=2">
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main class="page-connexion">
      <h1>Modifier mes données</h1>
      <p class="intro">Vous pouvez corriger votre prénom et votre nom.</p>

      <div class="carte carte-connexion">
        <form class="formulaire-connexion" action="enregistrer-profil.php" method="post">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($_SESSION["prenom"]); ?>" required>

          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($_SESSION["nom"]); ?>" required>

          <button type="submit" class="bouton">Enregistrer</button>
        </form>
        <p><a href="espace.php">Retour à mon espace</a></p>
      </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
