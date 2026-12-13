<?php /* NOTE : Page « Documentation » : mode d'emploi du site pour les utilisateurs et l'administrateur (page statique). */ ?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Documentation</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <h1>Comment utiliser le site</h1> <!-- Titre principal de la page -->

      <section> <!-- Début de section -->
        <h2>1. Naviguer :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Le menu en haut de chaque page permet d'aller sur : Accueil, Nos services, Actualités, Nous contacter, Mon espace et Mentions légales.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>2. Nous envoyer un message :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Page « Nous contacter » : écrire son nom, son adresse e-mail et son message, cocher la case d'accord, puis cliquer sur Envoyer.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>3. Se connecter :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Page « Mon espace » : taper son identifiant et son mot de passe, puis cliquer sur Se connecter. On arrive sur son espace personnel. Le bouton Se déconnecter permet de quitter son espace.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>4. Modifier ses données :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Une fois connecté, cliquer sur « Modifier mes données », corriger son prénom ou son nom, puis cliquer sur Enregistrer.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>5. Pour l'administrateur :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Dans son espace, l'administrateur a deux liens en plus :</p> <!-- Paragraphe -->
          <ul> <!-- Début de liste -->
            <li><strong>Gérer les utilisateurs</strong> : voir la liste des comptes, ajouter un compte avec le bouton Ajouter un compte, ou supprimer un compte avec le bouton Supprimer.</li> <!-- Élément de liste -->
            <li><strong>Modifier le texte de l'accueil</strong> : changer le texte de la rubrique « L'entreprise », puis cliquer sur Enregistrer.</li> <!-- Élément de liste -->
          </ul> <!-- Fin de liste -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->
