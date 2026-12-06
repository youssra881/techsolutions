<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs</title>
    <link rel="stylesheet" href="css/style.css?v=2">
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main>
      <h1>Gestion des utilisateurs</h1>
    <div class="carte">
    <p>Nombre de comptes : <?php echo count($utilisateurs); ?></p>
        
<table>
  <tr>
    <th>Prénom</th>
    <th>Nom</th>
    <th>Service</th>
    <th>Rôle</th>
  </tr>
  <?php foreach ($utilisateurs as $u) { ?>
  <tr>
    <td><?php echo $u["prenom"]; ?></td>
    <td><?php echo $u["nom"]; ?></td>
    <td><?php echo $u["service"]; ?></td>
    <td><?php echo $u["role"]; ?></td>
  </tr>
  <?php } ?>
</table> 
    </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html> 