<!DOCTYPE html>           
<html lang="fr">        
  <head>                  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Nous contacter</title>
    <link rel="stylesheet" href="css/style.css?v=2"> 
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>
      <main>
      <h1>Nous contacter</h1>
      <div class="carte">
        <ul>
        <li><strong>E-mail :</strong> contact@techsolutions.fr</li>
        <li><strong>Téléphone :</strong> 05 55 00 00 00</li>
        <li><strong>Adresse :</strong> 12 rue des Innovateurs, 19100 Brive-la-Gaillarde</li>
        </ul>
      </div>

      <div class="carte">
        <h2>Envoyez-nous un message :</h2>
        <form class="formulaire-connexion" action="envoyer-message.php" method="post">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" required>

          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" required>

          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required></textarea>

          <label>
            <input type="checkbox" name="accord" required>
            J'accepte que mes données soient utilisées pour répondre à ma demande.
          </label>

          <button type="submit" class="bouton">Envoyer</button>
        </form>
      </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>