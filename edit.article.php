<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $id = $_POST['id'];

    $stmt = $pdo->prepare("UPDATE articles SET titre=?, contenu=? WHERE id=?");
    $stmt->execute([$titre, $contenu, $id]);

    echo "Article mis à jour ! <a href='article.php?id=$id'>Voir</a>";
    exit;
} else {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id=?");
    $stmt->execute([$_GET['id']]);
    $article = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Modifier article</title></head>
<body>
    <h2>Modifier l'article</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= $article['id'] ?>">
        Titre : <input type="text" name="titre" value="<?= htmlspecialchars($article['titre']) ?>"><br>
        Contenu : <textarea name="contenu"><?= htmlspecialchars($article['contenu']) ?></textarea><br>
        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
