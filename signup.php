<?php

$username = $_POST['username'];
$email = $_POST['email'];
$suPassword = $_POST['password'];

try {
    require_once 'DataBase/dbCnx.php';
    $signup = 'INSERT INTO users (username, email, password) VALUES (?, ?, ?);';
    $stmt = $pdo->prepare($signup);
    $stmt->execute([$username, $email, $suPassword]);
    
    header("Location: index.php");
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}