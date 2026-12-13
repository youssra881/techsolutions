<?php /* NOTE : Page « Actualités » : page statique, cartes d'actualités avec lien vers la source. */ ?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Actualités</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <h1>Actualités :</h1> <!-- Titre principal de la page -->
      <div class="grille"> <!-- Cartes rangées en grille -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p class="date">Mis à jour le 3 décembre 2026</p> <!-- Date de l'actualité -->
          <h3>Mitel MiCollab et MiVoice : vulnérabilités activement exploitées :</h3> <!-- Sous-titre -->
          <p>Le CERT-FR alerte sur plusieurs failles dans ces solutions de téléphonie et de communication. Des correctifs et des mesures de durcissement sont proposés par l'éditeur.</p> <!-- Paragraphe -->
          <a href="https://cert.cyber.gouv.fr/alerte/CERTFR-2026-ALE-018/" target="_blank">Source : CERT-FR</a> <!-- Lien vers la source (nouvel onglet) -->
        </div> <!-- Fin du bloc -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p class="date">Publié le 4 décembre 2026</p> <!-- Date de l'actualité -->
          <h3>Microsoft Azure : une faille exploitée :</h3> <!-- Sous-titre -->
          <p>Une vulnérabilité permet à un attaquant d'obtenir plus de droits. Microsoft indique qu'elle est déjà exploitée : il faut appliquer la mise à jour rapidement.</p> <!-- Paragraphe -->
          <a href="https://cert.cyber.gouv.fr/avis/" target="_blank">Source : CERT-FR</a> <!-- Lien vers la source (nouvel onglet) -->
        </div> <!-- Fin du bloc -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p class="date">Publié le 4 décembre 2026</p> <!-- Date de l'actualité -->
          <h3>Noyau Linux : nouveaux correctifs pour nos serveurs :</h3> <!-- Sous-titre -->
          <p>Debian, Ubuntu, Red Hat et SUSE publient des correctifs pour le noyau Linux. Les serveurs concernés doivent être mis à jour.</p> <!-- Paragraphe -->
          <a href="https://cert.cyber.gouv.fr/avis/" target="_blank">Source : CERT-FR</a> <!-- Lien vers la source (nouvel onglet) -->
        </div> <!-- Fin du bloc -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p class="date">Publié le 2 décembre 2026</p> <!-- Date de l'actualité -->
          <h3>Fuite de données et cyberattaque :</h3> <!-- Sous-titre -->
          <p>La Bred banque populaire a été contrainte de suspendre temporairement son site internet et son application suite à une fuite de données et à une cyberattaque.</p> <!-- Paragraphe -->
          <a href="https://www.tf1info.fr/societe/fuite-de-donnees-cyberattaque-la-bred-banque-populaire-contrainte-de-suspendre-temporairement-son-site-internet-et-son-application-2479533.html" target="_blank">Source : Tf1Info</a> <!-- Lien vers la source (nouvel onglet) -->
        </div> <!-- Fin du bloc -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->
