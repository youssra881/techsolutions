<!DOCTYPE html>           
<html lang="fr">        
  <head>                  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Mentions légales</title>
    <link rel="stylesheet" href="css/style.css?v=2"> 
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main>
      <h1>Mentions légales</h1>
      <section>
        <h2>Éditeur du site :</h2>
        <div class="carte">
          <p>Ce site est édité par Youssra Mourtazik.</p>
        </div>
      </section>

      <section>
        <h2>Hébergement :</h2>
        <div class="carte">
          <p>Ce site est un projet d'étude (BTS SIO). Il est hébergé en local, sur l'ordinateur de son éditrice, avec le logiciel XAMPP.</p>
        </div>
      </section>

      <section>
        <h2>Confidentialité :</h2>
        <div class="carte">
          <p>TechSolutions respecte le RGPD : nous gardons seulement les données dont nous avons besoin, et nous ne les donnons à personne.</p>
        </div>
      </section>

      <section>
        <h2>Les données enregistrées :</h2>
        <div class="carte">
          <ul>
            <li>Formulaire de contact : nom, adresse e-mail et message.</li>
            <li>Compte : identifiant, prénom, nom, service, rôle et mot de passe (le mot de passe est enregistré sous forme d’empreinte, jamais en clair).</li>
          </ul>
        </div>
      </section>

      <section>
        <h2>Pourquoi ? :</h2>
        <div class="carte">
          <p>Ces données servent uniquement à répondre à vos demandes et à gérer votre compte. Vous donnez votre accord en cochant la case du formulaire de contact.</p>
        </div>
      </section>

      <section>
        <h2>Vos droits :</h2>
        <div class="carte">
          <p>Vous pouvez demander à voir, à corriger ou à supprimer vos données (droit d'accès, de rectification et d'effacement). Il suffit d'écrire à contact@techsolutions.fr.</p>
          <p>Le site n’utilise qu’un cookie technique : le numéro de session.</p>
        </div>
      </section>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>