<?php
require "inc/bdd.php";
$requete = $pdo->prepare("SELECT texte FROM contenu WHERE cle = ?");
$requete->execute(["accueil_entreprise"]);
$contenu = $requete->fetch();
?>
<!DOCTYPE html>           
<html lang="fr">        
  <head>                  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Accueil</title>
    <link rel="stylesheet" href="css/style.css?v=2"> 
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main>
      <section>
        <h1>Bienvenue sur notre site !</h1>
        <div class="boutons">
          <a class="bouton" href="services.php">Nos services</a>
          <a class="bouton secondaire" href="contact.php">Nous contacter</a>
        </div>
      </section>

      <section>
        <h2>L'entreprise :</h2>
        <div class="carte">
          <p><?php echo htmlspecialchars($contenu["texte"]); ?></p>
        <h2>Qui sommes-nous ?</h2>
           <p>TechSolutions a été créée à Brive-la-Gaillarde par deux techniciens. Une équipe de 50 salariés à votre 
          service depuis 2012, soit 14 ans d’expérience au service des entreprises.</p>
         </div>
      </section>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>