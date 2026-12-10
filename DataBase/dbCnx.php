<?php

$host = "localhost";
$dbname = "gestion_etudiants";
$dbuser = "root";
$password = "";

$dsn = "mysql:host=$host;dbname=$dbname";

try {
    $pdo = new PDO(
        $dsn,
        $dbuser,
        $password
    );
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
} catch (PDOException $e) {
    echo "Erreur de connexion: " . $e->getMessage();
}
