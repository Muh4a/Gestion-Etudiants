<?php


$id = $_POST['id'];
try {
    require_once "./DataBase/dbCnx.php";
    $delete = 'DELETE FROM etudiants WHERE id=?';
    $stmt = $pdo->prepare($delete);

    $stmt->execute([$id]);

    header("Location: etudiants.php");

    die();
} catch (PDOException $e) {
    die("Query failed: ". $e->getMessage());
}