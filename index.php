<?php
require 'config.php'; // Connexion à la base et session_start()

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php'); // Redirige vers la page de connexion
    exit;
}

// Récupérer tous les articles
$stmt = $pdo->query("
    SELECT id, titre, auteur, contenu
    FROM articles
    ORDER BY date_publication DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal en ligne</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Roboto', sans-serif; background:#121212; color:#f1f1f1; }
        a { text-decoration:none; color:inherit; }

        header {
            display:flex; justify-content:space-between; align-items:center;
            padding:25px 40px;
            background:linear-gradient(90deg,#0f2027,#203a43,#2c5364);
            box-shadow:0 5px 15px rgba(0,0,0,0.4);
            flex-wrap:wrap;
        }
        header h1 { font-family:'Playfair Display', serif; font-size:2.5rem; color:#fff; }
        header div a { margin-left:20px; font-weight:bold; transition:0.3s; }
        header div a:hover { color:#ffd700; }

        .btn-ajouter {
            background:#ff6f61; padding:10px 18px; border-radius:50px; color:#fff;
            transition:transform 0.3s, box-shadow 0.3s;
        }
        .btn-ajouter:hover { transform:scale(1.1); box-shadow:0 5px 20px rgba(255,111,97,0.5); }

        main {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:25px; padding:30px 40px;
        }

        article {
            background:#1e1e1e; border-radius:15px; padding:20px;
            box-shadow:0 10px 20px rgba(0,0,0,0.5); transition:transform 0.4s, box-shadow 0.4s;
            display:flex; flex-direction:column;
        }
        article:hover { transform:translateY(-10px); box-shadow:0 20px 30px rgba(255,255,255,0.15); }

        article h2 a {
            color:#ff6f61; font-family:'Playfair Display', serif; font-size:1.6rem;
            transition:color 0.3s, text-shadow 0.3s;
        }
        article h2 a:hover { color:#ffd700; text-shadow:0 0 10px #ffd700; }

        article .excerpt {
            flex:1; max-height:100px; overflow-y:auto; margin-top:10px;
            line-height:1.5; text-align:justify; overflow-wrap:break-word; word-break:break-word;
            color:#ccc;
        }
        article .excerpt::-webkit-scrollbar { width:6px; }
        article .excerpt::-webkit-scrollbar-thumb { background:#ff6f61; border-radius:10px; }
        article .excerpt::-webkit-scrollbar-track { background:transparent; }

        article small { display:block; margin-top:15px; color:#999; font-size:0.85rem; }
        article .read-more { margin-top:15px; text-align:center; }
        article .read-more a {
            color:#fff; background:#00bcd4; padding:8px 18px; border-radius:25px;
            text-decoration:none; font-weight:bold; transition:0.3s;
        }
        article .read-more a:hover { background:#00e6e6; color:#000; box-shadow:0 0 12px #00e6e6; }

        @media(max-width:600px){
            header { flex-direction:column; align-items:flex-start; }
            header h1 { margin-bottom:15px; font-size:2rem; }
            article .excerpt { max-height:80px; }
        }
    </style>
</head>
<body>

<header>
    <h1>Journal en ligne</h1>
    <div>
        Bonjour, <?= htmlspecialchars($_SESSION['user']['nom']) ?> |
        <a href="logout.php">Déconnexion</a>
        <a href="ajouter_article.php" class="btn-ajouter">Ajouter un article</a>
    </div>
</header>

<main>
<?php while ($article = $stmt->fetch()): 
    $aperçu = substr($article['contenu'], 0, 150);
    if (strlen($article['contenu']) > 150) $aperçu .= '...';
?>
    <article>
        <h2><a href="article.php?id=<?= $article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h2>
        <div class="excerpt"><?= nl2br(htmlspecialchars($aperçu)) ?></div>
        <small>Auteur : <?= htmlspecialchars($article['auteur']) ?></small>
        <div class="read-more"><a href="article.php?id=<?= $article['id'] ?>">Lire plus</a></div>
    </article>
<?php endwhile; ?>
</main>

</body>
</html>
