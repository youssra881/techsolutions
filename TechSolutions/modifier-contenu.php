<?php // Début du code PHP
// NOTE : Formulaire pour modifier le texte de l'accueil (réservé à l'administrateur).
//        Envoie vers enregistrer-contenu.php.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-admin.php"; // Page réservée à l'administrateur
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
    <title>Modifier le texte de l'accueil</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <h1>Modifier le texte de l'accueil</h1> <!-- Titre principal de la page -->
      <div class="carte"> <!-- Carte (bloc encadré) -->
        <form class="formulaire-connexion" action="enregistrer-contenu.php" method="post"> <!-- Formulaire (envoi en POST, données non visibles dans l'adresse) -->
          <textarea id="texte" name="texte" rows="6" required><?php echo htmlspecialchars($contenu["texte"]); ?></textarea> <!-- Affiche le texte lu en base (sécurisé) -->

          <button type="submit" class="bouton">Enregistrer</button> <!-- Bouton qui envoie le formulaire -->
        </form> <!-- Fin du formulaire -->
        <p><a href="espace.php">Retour à mon espace</a></p> <!-- Paragraphe -->
      </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->
