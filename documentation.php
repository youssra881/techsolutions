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
      <h1>Documentation d'utilisation</h1>

      <section>
        <h2>1. Ouvrir le site :</h2>
        <div class="carte">
          <ol>
            <li>Ouvrir XAMPP Control Panel.</li>
            <li>Cliquer sur Start à côté de Apache, puis de MySQL : les deux doivent passer au vert.</li>
            <li>Ouvrir Firefox et taper : <strong>http://localhost/techsolutions/</strong></li>
          </ol>
          <p>La base de données se trouve dans le fichier <strong>sql/techsolutions.sql</strong> (à importer dans phpMyAdmin, dans une base nommée techsolutions).</p>
        </div>
      </section>

      <section>
        <h2>2. Naviguer :</h2>
        <div class="carte">
          <p>Le menu du haut permet d'aller sur : Accueil, Nos services, Actualités, Nous contacter, Mon espace et Mentions légales.</p>
        </div>
      </section>

      <section>
        <h2>3. Envoyer un message :</h2>
        <div class="carte">
          <p>Page « Nous contacter » : remplir le nom, l'adresse e-mail et le message, cocher la case d'accord, puis cliquer sur Envoyer. Le message est enregistré dans la base de données.</p>
        </div>
      </section>

      <section>
        <h2>4. Se connecter :</h2>
        <div class="carte">
          <p>Page « Mon espace » : taper son identifiant et son mot de passe, puis cliquer sur Se connecter. Une fois connecté, on arrive sur son espace personnel. Le bouton Se déconnecter termine la session.</p>
          <p>Comptes de test : <strong>mdurand</strong> (administrateur) et <strong>jmoreau</strong> (salarié).</p>
        </div>
      </section>

      <section>
        <h2>5. Modifier ses données (tous les comptes) :</h2>
        <div class="carte">
          <p>Dans son espace, cliquer sur « Modifier mes données », changer le prénom ou le nom, puis cliquer sur Enregistrer.</p>
        </div>
      </section>

      <section>
        <h2>6. Partie administrateur :</h2>
        <div class="carte">
          <p>Seul l'administrateur voit ces liens dans son espace :</p>
          <ul>
            <li><strong>Gérer les utilisateurs</strong> : la liste de tous les comptes.</li>
            <li><strong>Voir les messages reçus</strong> : les messages envoyés par le formulaire de contact.</li>
            <li><strong>Modifier le texte de l'accueil</strong> : changer le texte de la rubrique « L'entreprise » de la page d'accueil.</li>
          </ul>
          <p>Un salarié qui essaie d'ouvrir ces pages est renvoyé vers son espace.</p>
        </div>
      </section>
    </main>

    <?php include "inc/pied.php"; ?>
  </body>
</html>
