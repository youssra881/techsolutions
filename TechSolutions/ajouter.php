<?php // Début du code PHP
// NOTE : Formulaire de création de compte (réservé à l'administrateur).
//        Envoie vers creer.php.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-admin.php"; // Page réservée à l'administrateur
?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Ajouter un compte</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main class="page-connexion"> <!-- Début du contenu principal -->
      <h1>Ajouter un compte</h1> <!-- Titre principal de la page -->

      <div class="carte carte-connexion"> <!-- Carte (bloc encadré) -->
        <form class="formulaire-connexion" action="creer.php" method="post"> <!-- Formulaire (envoi en POST, données non visibles dans l'adresse) -->
          <label for="prenom">Prénom</label> <!-- Étiquette du champ -->
          <input type="text" id="prenom" name="prenom" required> <!-- Champ de texte (obligatoire) -->

          <label for="nom">Nom</label> <!-- Étiquette du champ -->
          <input type="text" id="nom" name="nom" required> <!-- Champ de texte (obligatoire) -->

          <label for="service">Service</label> <!-- Étiquette du champ -->
          <input type="text" id="service" name="service" required> <!-- Champ de texte (obligatoire) -->

          <label for="identifiant">Identifiant</label> <!-- Étiquette du champ -->
          <input type="text" id="identifiant" name="identifiant" required> <!-- Champ de texte (obligatoire) -->

          <label for="mot_de_passe">Mot de passe de départ</label> <!-- Étiquette du champ -->
          <input type="password" id="mot_de_passe" name="mot_de_passe" required> <!-- Champ mot de passe (caractères masqués) -->

          <label for="role">Rôle</label> <!-- Étiquette du champ -->
          <select id="role" name="role"> <!-- Liste déroulante -->
            <option value="salarie">Salarié</option> <!-- Choix de la liste -->
            <option value="admin">Administrateur</option> <!-- Choix de la liste -->
          </select> <!-- Fin de la liste déroulante -->

          <button type="submit" class="bouton">Créer le compte</button> <!-- Bouton qui envoie le formulaire -->
        </form> <!-- Fin du formulaire -->
        <p><a href="utilisateurs.php">Retour à la liste des comptes</a></p> <!-- Paragraphe -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->
