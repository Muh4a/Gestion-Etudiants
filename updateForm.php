<?php
require_once "DataBase/dbCnx.php";

$id = $_POST['id'];

$sql = "SELECT * FROM etudiants WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$etudiant = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <section class="main-page">
    <div class="add-box">
      <form action="update.php" method="POST">

          <input type="hidden" name="id"
                value="<?= $etudiant['id'] ?>">

          <label for="nom">Nom</label>
          <input type="text" name="nom" id="nom"
                value="<?= $etudiant['nom'] ?>">

          <label for="prenom">Prénom</label>
          <input type="text" name="prenom" id="prenom"
                value="<?= $etudiant['prenom'] ?>">

          <label for="email">Email</label>
          <input type="email" name="email" id="email"
                value="<?= $etudiant['email'] ?>">

          <div class="add-box-buttons">
            <form action="etudiants.php">
                <button type="submit" class="add-box-button-reset">Annuler</button>
            </form>
            <button type="submit">Ajouter</button>
          </div>

      </form>
    </div>
  </section>

</body>
</html>