<!DOCTYPE html>           
<html lang="fr">        
  <head>                  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Mon espace</title>
    <link rel="stylesheet" href="css/style.css"> 
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main class="page-connexion">
      <h1>Espace client :</h1>
      <p class="intro">Connectez-vous pour modifier vos données personnelles.</p>

      <div class="carte carte-connexion">
        <h2>Se connecter</h2>
        <form class="formulaire-connexion" action="verifier.php" method="post">
  <label for="identifiant">Identifiant</label>
  <input type="text" id="identifiant" name="identifiant" required>

  <label for="mot_de_passe">Mot de passe</label>
  <input type="password" id="mot_de_passe" name="mot_de_passe" required>

  <button type="submit" class="bouton">Se connecter</button>
        </form>

        <p>Pas encore de compte ?</p>
        <a class="bouton" href="#">Créer un compte client</a>
      </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>