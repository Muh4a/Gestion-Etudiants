<?php

$id = $_POST['id'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];

try {
    require_once "./DataBase/dbCnx.php";

    $update = "UPDATE etudiants 
           SET nom = ?, prenom = ?, email = ? 
           WHERE id = ?";

    $stmt = $pdo->prepare($update);
    $stmt->execute([$nom, $prenom, $email, $id]);

    header("Location: etudiants.php");
    die();
} catch (PDOException $e) {
    die("Query failed: ". $e->getMessage());
}

