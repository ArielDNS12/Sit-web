<?php
$host = 'localhost';
$db = 'journal_en_ligne'; // ou 'journal_en_ligne' si tu as changé le nom de la base
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options); // <-- crée la variable $pdo
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

session_start();
?>
