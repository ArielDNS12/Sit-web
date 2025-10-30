<?php
require 'config.php'; // Connexion à la base et session_start()

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter un article</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: auto; text-align: center; padding-top: 50px; }
        a { color: #2e86de; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<h2>Ajouter un nouvel article</h2>
<p>Pour ajouter un nouveau article, veuillez nous contacter sur notre WhatsApp :</p>
<p><a href="https://wa.me/+22871565677" target="_blank">📱 Contacter sur WhatsApp</a></p>

</body>
</html>
