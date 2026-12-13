<?php // Début du code PHP
// NOTE : Formulaire pour modifier son prénom et son nom (réservé aux personnes connectées).
//        Envoie vers enregistrer-profil.php.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-connecte.php"; // Page réservée aux personnes connectées
?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Modifier mes données</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main class="page-connexion"> <!-- Début du contenu principal -->
      <h1>Modifier mes données</h1> <!-- Titre principal de la page -->
      <p class="intro">Vous pouvez corriger votre prénom et votre nom.</p> <!-- Phrase d'introduction -->

      <div class="carte carte-connexion"> <!-- Carte (bloc encadré) -->
        <form class="formulaire-connexion" action="enregistrer-profil.php" method="post"> <!-- Formulaire (envoi en POST, données non visibles dans l'adresse) -->
          <label for="prenom">Prénom</label> <!-- Étiquette du champ -->
          <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($_SESSION["prenom"]); ?>" required> <!-- Champ prénom, prérempli avec la valeur actuelle -->

          <label for="nom">Nom</label> <!-- Étiquette du champ -->
          <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($_SESSION["nom"]); ?>" required> <!-- Champ nom, prérempli avec la valeur actuelle -->

          <button type="submit" class="bouton">Enregistrer</button> <!-- Bouton qui envoie le formulaire -->
        </form> <!-- Fin du formulaire -->
        <p><a href="espace.php">Retour à mon espace</a></p> <!-- Paragraphe -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->
