<?php /* NOTE : Page « Nous contacter » : coordonnées + formulaire. Le formulaire envoie nom, email et message vers envoyer-message.php (méthode POST). */ ?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Nous contacter</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->
      <main> <!-- Début du contenu principal -->
      <h1>Nous contacter</h1> <!-- Titre principal de la page -->
      <div class="carte"> <!-- Carte (bloc encadré) -->
        <ul> <!-- Début de liste -->
        <li><strong>E-mail :</strong> contact@techsolutions.fr</li> <!-- Élément de liste -->
        <li><strong>Téléphone :</strong> 05 55 00 00 00</li> <!-- Élément de liste -->
        <li><strong>Adresse :</strong> 12 rue des Innovateurs, 19100 Brive-la-Gaillarde</li> <!-- Élément de liste -->
        </ul> <!-- Fin de liste -->
      </div> <!-- Fin du bloc -->

      <div class="carte"> <!-- Carte (bloc encadré) -->
        <h2>Envoyez-nous un message :</h2> <!-- Titre de section -->
        <form class="formulaire-connexion" action="envoyer-message.php" method="post"> <!-- Formulaire (envoi en POST, données non visibles dans l'adresse) -->
          <label for="nom">Nom</label> <!-- Étiquette du champ -->
          <input type="text" id="nom" name="nom" required> <!-- Champ de texte (obligatoire) -->

          <label for="email">Adresse e-mail</label> <!-- Étiquette du champ -->
          <input type="email" id="email" name="email" required> <!-- Champ adresse e-mail -->

          <label for="message">Message</label> <!-- Étiquette du champ -->
          <textarea id="message" name="message" rows="5" required></textarea> <!-- Zone de texte sur plusieurs lignes -->

          <label> <!-- Étiquette de la case à cocher -->
            <input type="checkbox" name="accord" required> <!-- Case à cocher obligatoire (accord sur les données) -->
            J'accepte que mes données soient utilisées pour répondre à ma demande.
          </label> <!-- Fin de l'étiquette -->

          <button type="submit" class="bouton">Envoyer</button> <!-- Bouton qui envoie le formulaire -->
        </form> <!-- Fin du formulaire -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->