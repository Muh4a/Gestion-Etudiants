<?php

try {
  require_once "dbCnx.php";
  $sql = 'SELECT * FROM etudiants;';
} catch (PDOException $e) {
  echo $e->getMessage();
}

?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Etudiants</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <section class="main-page">
      <div class="main-box">
        <div class="head">
          <h1>Bonjour,</h1>

          <p>
            Un petit exercice pour ajouter, supprimer et afficher des étuidants.
          </p>

          <button onclick="afficherAddBox()">Ajouter</button>
        </div>
      </div>

      <div class="add-box" id="add-box" hidden>
        <h2 style="margin-bottom: 10px">Ajouter un étuidant</h2>

        <form action="add.php" method="POST">
          <label for="nom">Nom</label>
          <input type="text" name="nom" id="nom" />

          <label for="prenom">Prenom</label>
          <input type="text" name="prenom" id="prenom" />

          <label for="email">Email</label>
          <input type="text" name="email" id="email" />

          <div class="add-box-buttons">
            <button
              type="button"
              onclick="cacherAddBox()"
              class="add-box-button-reset"
            >
              Fermer
            </button>
            <button type="reset" class="add-box-button-reset">Annuler</button>
            <button type="submit">Ajouter</button>
          </div>
        </form>
      </div>

      <div class="list-box">
        <h2>Liste étudiants</h2>
        <table>
          <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Email</th>
            <th></th>
          </tr>
          <?php foreach($pdo->query($sql) as $row) { ?>
          <tr>
            <td>
              <?php echo $row['id']; ?>
            </td>
            <td>
              <?php echo $row['nom']; ?>
            </td>
            <td>
              <?php echo $row['prenom']; ?>
            </td>
            <td>
              <?php echo $row['email']; ?>
            </td>
            <td class="actions">
                <form action="update.php" method="POST">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn-modifier">Modifier</button>
                </form>
                <form action="delete.php" method="POST">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn-supprimer">Supprimer</button>
                </form>
            </td>
          </tr>
          <?php } ?>
        </table>
      </div>
    </section>

    <script src="script.js"></script>
  </body>
</html>