<?php
$host = 'localhost';
$db   = 'journal_en_ligne';  // nom exact de ta base
$user = 'root';              
$pass = '';                  
$charset = 'utf8mb4';        // compatible avec utf8mb4_unicode_ci

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "Connexion réussie !";
} catch (\PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}
?>
