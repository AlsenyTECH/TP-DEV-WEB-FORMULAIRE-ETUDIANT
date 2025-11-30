<?php

$host = 'localhost';
$dbname = 'gestion_etudiants';
$user = 'root';
$pass = '';

function db() {
    global $host, $dbname, $user, $pass;
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Connexion impossible: " . $e->getMessage());
    }
}
?>