<?php
require 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Accès refusé !");
}

$users = $pdo->query("SELECT id, nom, email, role FROM utilisateurs")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Administration</title></head>
<body>
    <h1>Administration</h1>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th></tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['nom']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['role'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
