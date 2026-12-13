<?php /* NOTE : Page « Nos services » : page statique (cartes HTML), aucune base de données. */ ?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Nos services</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <h1>Nos services</h1> <!-- Titre principal de la page -->
      <div class="grille"> <!-- Cartes rangées en grille -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <h3>Développement logiciel et interfaces web :</h3> <!-- Sous-titre -->
          <p> Nous créons et faisons évoluer des logiciels adaptés aux besoins de nos clients. Nous concevons aussi des interfaces web simples à utiliser. </p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <h3> Systèmes, réseaux et sécurité :</h3> <!-- Sous-titre -->
          <p> Nous installons et entretenons les ordinateurs, les serveurs et les réseaux. Nous mettons aussi en place des mesures pour protéger les équipements et les données.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <h3> Support client :</h3> <!-- Sous-titre -->
          <p> Nous répondons aux demandes d’assistance et aidons les clients à résoudre leurs problèmes informatiques.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <h3> Nos techniciens :</h3> <!-- Sous-titre -->
          <ul> <!-- Début de liste -->
          <li> Sofia Garcia </li> <!-- Sofia Garcia : service Technique (login sgarcia) -->
          <li> Thomas Leroy </li> <!-- Thomas Leroy : service Technique (login tleroy) -->
          <li> Lucas Petit </li> <!-- Lucas Petit : service Technique (login lpetit) -->
          </ul> <!-- Fin de liste -->
        </div> <!-- Fin du bloc -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->