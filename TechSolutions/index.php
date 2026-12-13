<?php // Début du code PHP
// NOTE : Page d'accueil.
//        Lit le texte « L'entreprise » dans la table contenu (clé accueil_entreprise) et l'affiche.
require "inc/bdd.php"; // Charge la connexion à la base
$requete = $pdo->prepare("SELECT texte FROM contenu WHERE cle = ?"); // Prépare une lecture en base (? = valeur à venir)
$requete->execute(["accueil_entreprise"]); // Lance la requête avec les valeurs
$contenu = $requete->fetch(); // Récupère la ligne trouvée
?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Accueil</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <section> <!-- Début de section -->
        <h1>Bienvenue sur notre site !</h1> <!-- Titre principal de la page -->
        <div class="boutons"> <!-- Groupe de boutons -->
          <a class="bouton" href="services.php">Nos services</a> <!-- Lien en forme de bouton -->
          <a class="bouton secondaire" href="contact.php">Nous contacter</a> <!-- Lien en forme de bouton -->
        </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->

      <section> <!-- Début de section -->
        <h2>L'entreprise :</h2> <!-- Titre de section -->
        <div class="carte"> <!-- Carte (bloc encadré) -->
          <p><?php echo htmlspecialchars($contenu["texte"]); ?></p> <!-- Affiche le texte lu en base (sécurisé) -->
        <h2>Qui sommes-nous ?</h2> <!-- Titre de section -->
           <p>TechSolutions a été créée à Brive-la-Gaillarde par deux techniciens. Une équipe de 50 salariés à votre <!-- Paragraphe -->
          service depuis 2012, soit 14 ans d’expérience au service des entreprises.</p>
         </div> <!-- Fin du bloc -->
      </section> <!-- Fin de section -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->