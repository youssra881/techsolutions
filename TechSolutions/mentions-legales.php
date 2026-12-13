<?php /* NOTE : Page « Mentions légales » : éditeur, hébergement, RGPD et droits des utilisateurs (page statique). */ ?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Mentions légales</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <h1>Mentions légales</h1> <!-- Titre principal de la page -->
      <section> <!-- Début de section -->
        <h2>Éditeur du site :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Ce site est édité par YMinformatique.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>Hébergement :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Ce site est hébergé sur le serveur de l'entreprise TechSolutions, 12 rue des Innovateurs, 19100 Brive-la-Gaillarde.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>Confidentialité :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>TechSolutions respecte le RGPD : nous gardons seulement les données dont nous avons besoin, et nous ne les donnons à personne.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>Les données enregistrées :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <ul> <!-- Début de liste -->
            <li>Formulaire de contact : nom, adresse e-mail et message.</li> <!-- Élément de liste -->
            <li>Compte : identifiant, prénom, nom, service, rôle et mot de passe (le mot de passe est enregistré sous forme d’empreinte, jamais en clair).</li> <!-- Élément de liste -->
          </ul> <!-- Fin de liste -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>Pourquoi ? :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Ces données servent uniquement à répondre à vos demandes et à gérer votre compte. Vous donnez votre accord en cochant la case du formulaire de contact.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>Vos droits :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p>Vous pouvez demander à voir, à corriger ou à supprimer vos données (droit d'accès, de rectification et d'effacement). Il suffit d'écrire à contact@techsolutions.fr.</p> <!-- Paragraphe -->
          <p>Le site n’utilise qu’un cookie technique : le numéro de session.</p> <!-- Paragraphe -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->