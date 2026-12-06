<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentation</title>
    <link rel="stylesheet" href="css/style.css?v=2">
  </head>
  <body>
    <header>
      <img src="images/logo.png" width="200">
      <?php include "inc/menu.php"; ?>
    </header>

    <main>
      <h1>Comment utiliser le site</h1>

      <section>
        <h2>1. Naviguer :</h2>
        <div class="carte">
          <p>Le menu en haut de chaque page permet d'aller sur : Accueil, Nos services, Actualités, Nous contacter, Mon espace et Mentions légales.</p>
        </div>
      </section>

      <section>
        <h2>2. Nous envoyer un message :</h2>
        <div class="carte">
          <p>Page « Nous contacter » : écrire son nom, son adresse e-mail et son message, cocher la case d'accord, puis cliquer sur Envoyer.</p>
        </div>
      </section>

      <section>
        <h2>3. Se connecter :</h2>
        <div class="carte">
          <p>Page « Mon espace » : taper son identifiant et son mot de passe, puis cliquer sur Se connecter. On arrive sur son espace personnel. Le bouton Se déconnecter permet de quitter son espace.</p>
        </div>
      </section>

      <section>
        <h2>4. Modifier ses données :</h2>
        <div class="carte">
          <p>Une fois connecté, cliquer sur « Modifier mes données », corriger son prénom ou son nom, puis cliquer sur Enregistrer.</p>
        </div>
      </section>

      <section>
        <h2>5. Pour l'administrateur :</h2>
        <div class="carte">
          <p>Dans son espace, l'administrateur a trois liens en plus :</p>
          <ul>
            <li><strong>Gérer les utilisateurs</strong> : voir la liste des comptes.</li>
            <li><strong>Voir les messages reçus</strong> : lire les messages envoyés depuis « Nous contacter ».</li>
            <li><strong>Modifier le texte de l'accueil</strong> : changer le texte de la rubrique « L'entreprise », puis cliquer sur Enregistrer.</li>
          </ul>
        </div>
      </section>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
