<?php // Début du code PHP
// NOTE : Liste des comptes (réservé à l'administrateur).
//        Chaque ligne a un bouton Supprimer (sauf son propre compte) qui envoie vers supprimer.php.
session_start(); // Ouvre la session (mémoire de la connexion)
require "inc/verif-admin.php"; // Page réservée à l'administrateur
require "inc/bdd.php"; // Charge la connexion à la base

$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom"); // Lit les comptes, triés par nom
$utilisateurs = $requete->fetchAll(); // Récupère toutes les lignes trouvées
?>
<!DOCTYPE html> <!-- Type de document : HTML5 -->
<html lang="fr"> <!-- Début de la page (langue : français) -->
  <head> <!-- Début de l'en-tête (infos non affichées) -->
    <meta charset="utf-8"> <!-- Encodage UTF-8 (pour les accents) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Affichage adapté aux mobiles -->
    <title>Gestion des utilisateurs</title> <!-- Titre affiché dans l'onglet -->
    <link rel="stylesheet" href="css/style.css?v=2"> <!-- Lie la feuille de style CSS -->
  </head> <!-- Fin de l'en-tête -->
  <body> <!-- Début du contenu visible -->
    <header> <!-- Début du haut de page -->
      <img src="images/logo.png" width="200"> <!-- Logo de l'entreprise -->
      <?php include "inc/menu.php"; ?> <!-- Insère le menu de navigation -->
    </header> <!-- Fin du haut de page -->

    <main> <!-- Début du contenu principal -->
      <h1>Gestion des utilisateurs</h1> <!-- Titre principal de la page -->
    <div class="carte"> <!-- Carte (bloc encadré) -->
    <p>Nombre de comptes : <?php echo count($utilisateurs); ?></p> <!-- Affiche le nombre de comptes -->
    <p><a class="bouton" href="ajouter.php">Ajouter un compte</a></p> <!-- Paragraphe -->
        
<table> <!-- Début du tableau -->
  <tr> <!-- Ligne du tableau -->
    <th>Prénom</th> <!-- Titre de colonne -->
    <th>Nom</th> <!-- Titre de colonne -->
    <th>Service</th> <!-- Titre de colonne -->
    <th>Rôle</th> <!-- Titre de colonne -->
    <th>Action</th> <!-- Titre de colonne -->
  </tr> <!-- Fin de ligne -->
  <?php foreach ($utilisateurs as $u) { ?> <!-- Répète pour chaque compte -->
  <tr> <!-- Ligne du tableau -->
    <td><?php echo htmlspecialchars($u["prenom"]); ?></td> <!-- Affiche le prénom (sécurisé) -->
    <td><?php echo htmlspecialchars($u["nom"]); ?></td> <!-- Affiche le nom (sécurisé) -->
    <td><?php echo htmlspecialchars($u["service"]); ?></td> <!-- Affiche le service (sécurisé) -->
    <td><?php echo htmlspecialchars($u["role"]); ?></td> <!-- Affiche le rôle (sécurisé) -->
    <td> <!-- Cellule du tableau -->
      <?php if ($u["id"] != $_SESSION["id"]) { ?> <!-- Pas de bouton sur son propre compte -->
      <form action="supprimer.php" method="post"> <!-- Formulaire (envoi en POST, données non visibles dans l'adresse) -->
        <input type="hidden" name="id" value="<?php echo $u["id"]; ?>"> <!-- Numéro du compte, champ caché -->
        <button type="submit" class="bouton bouton-supprimer">Supprimer</button> <!-- Bouton qui envoie le formulaire -->
      </form> <!-- Fin du formulaire -->
      <?php } ?> <!-- Fin de la condition ou de la boucle PHP -->
    </td>
  </tr> <!-- Fin de ligne -->
  <?php } ?> <!-- Fin de la condition ou de la boucle PHP -->
</table> <!-- Fin du tableau -->
    </div> <!-- Fin du bloc -->
    </main> <!-- Fin du contenu principal -->

    <?php include "inc/pied.php"; ?> <!-- Insère le pied de page -->
  </body> <!-- Fin du contenu visible -->
</html> <!-- Fin de la page -->