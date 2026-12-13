<?php /* NOTE : Page de connexion. Le formulaire envoie identifiant + mot de passe vers verifier.php (méthode POST). */ ?>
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
      <h1>Espace client :</h1> <!-- Titre principal de la page -->
      <p class="intro">Connectez-vous pour modifier vos données personnelles.</p> <!-- Phrase d'introduction -->

      <div class="carte carte-connexion"> <!-- Carte (bloc encadré) -->
        <h2>Se connecter</h2> <!-- Titre de section -->
        <form class="formulaire-connexion" action="verifier.php" method="post"> <!-- Formulaire (envoi en POST, données non visibles dans l'adresse) -->
  <label for="identifiant">Identifiant</label> <!-- Étiquette du champ -->
  <input type="text" id="identifiant" name="identifiant" required> <!-- Champ de texte (obligatoire) -->

  <label for="mot_de_passe">Mot de passe</label> <!-- Étiquette du champ -->
  <input type="password" id="mot_de_passe" name="mot_de_passe" required> <!-- Champ mot de passe (caractères masqués) -->

  <button type="submit" class="bouton">Se connecter</button> <!-- Bouton qui envoie le formulaire -->
        </form> <!-- Fin du formulaire -->

      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->