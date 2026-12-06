<!DOCTYPE html>           
<html lang="fr">        
  <head>                  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Actualités</title>
    <link rel="stylesheet" href="css/style.css?v=2"> 
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header> 

    <main>
      <h1>Actualités :</h1>
     <div class="grille">
     <div class="carte">
     <p class="date"> Publié le 26 novembre 2026</p>
      <h3> Des vulnérabilités touchent PHP :</h3>
      <p>Le CERT-FR recommande d'appliquer les correctifs dès qu'ils sont disponibles.</p>
      <a href="https://cert.cyber.gouv.fr/alerte/CERTFR-2026-ALE-014/" target="_blank">Source : CERT-FR</a>
      </div>
    <div class="carte">
    <p class="date"> Publié le 26 novembre 2026</p>
      <h3>Des vulnérabilités touchent Ivanti Connect Secure :</h3>
      <p>Le CERT-FR signale plusieurs vulnérabilités et recommande d'installer les correctifs.</p>
      <a href="https://cert.cyber.gouv.fr/alerte/CERTFR-2026-ALE-013/" target="_blank">Source : CERT-FR</a>
      </div>
      <div class="carte"> 
    <p class="date">Publié le 2 décembre 2026</p>
      <h3>Fuite de données et cyberattaque :</h3>
      <p>La Bred banque populaire a été contrainte de suspendre temporairement son site internet et son application suite à une fuite de données et à une cyberattaque.</p>
      <a href="https://www.tf1info.fr/societe/fuite-de-donnees-cyberattaque-la-bred-banque-populaire-contrainte-de-suspendre-temporairement-son-site-internet-et-son-application-2479533.html" target="_blank">Source : Tf1Info</a>
      </div> 
     </div>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>