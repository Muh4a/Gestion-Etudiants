<?php

$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$email = $_POST["email"];

try {
    require_once "dbCnx.php";
    $add = "INSERT INTO etudiants (nom, prenom, email) VALUES (?, ?, ?);";

    $stmt = $pdo->prepare($add);

    $stmt->execute([$nom, $prenom, $email]);

    header("Location: index.php");

    die();
} catch (PDOException $e) {
    die("Query failed: ". $e->getMessage());
}
