<?php
session_start();
require "inc/verif-admin.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT nom, email, message, date_envoi FROM messages ORDER BY date_envoi DESC");
$messages = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages reçus</title>
    <link rel="stylesheet" href="css/style.css?v=2">
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main>
      <h1>Messages reçus</h1>
      <div class="carte">
        <p>Nombre de messages : <?php echo count($messages); ?></p>

        <table>
          <tr>
            <th>Date</th>
            <th>Nom</th>
            <th>E-mail</th>
            <th>Message</th>
          </tr>
          <?php foreach ($messages as $m) { ?>
          <tr>
            <td><?php echo $m["date_envoi"]; ?></td>
            <td><?php echo htmlspecialchars($m["nom"]); ?></td>
            <td><?php echo htmlspecialchars($m["email"]); ?></td>
            <td><?php echo htmlspecialchars($m["message"]); ?></td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>