<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$requete = $pdo->prepare("SELECT texte FROM contenu WHERE cle = ?");
$requete->execute(["accueil_entreprise"]);
$contenu = $requete->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le texte de l'accueil</title>
    <link rel="stylesheet" href="css/style.css?v=2">
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main>
      <h1>Modifier le texte de l'accueil</h1>
      <div class="carte">
        <form class="formulaire-connexion" action="enregistrer-contenu.php" method="post">
          <label for="texte">Texte de la rubrique « L'entreprise »</label>
          <textarea id="texte" name="texte" rows="6" required><?php echo htmlspecialchars($contenu["texte"]); ?></textarea>

          <button type="submit" class="bouton">Enregistrer</button>
        </form>
        <p><a href="espace.php">Retour à mon espace</a></p>
      </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
