<?php

$username = $_POST['username'];
$liPassword = $_POST['password'];

try {
    require_once 'DataBase/dbCnx.php';
    $login = 'SELECT * FROM users WHERE username = ? OR email = ?;';
    $stmt = $pdo->prepare($login);
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    if ($user) {
        if ($liPassword === $user['password']) {
            header("Location: etudiants.php");
        } else {
            echo "Mot de passe incorrect.";
        }
    } else {
        echo "Utilisateur introuvable.";
    }
    

} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}