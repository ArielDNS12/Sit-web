<<?php
require 'config.php'; // contient déjà session_start()

// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Vérifie l'ID de l'article
if (!isset($_GET['id'])) {
    echo "Article introuvable.";
    exit;
}

$id = (int) $_GET['id'];

// Récupère l'article depuis la base
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    echo "Article introuvable.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($article['titre']) ?> - Journal en ligne</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
            min-height: 100vh;
        }

        header {
            text-align: center;
            padding: 20px;
            font-size: 1.3em;
            color: #00e6e6;
            letter-spacing: 1px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(12px);
            padding: 40px;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            font-size: 2.4em;
            color: #00e6e6;
            text-shadow: 0 0 10px rgba(0, 230, 230, 0.6);
            margin-bottom: 10px;
        }

        .meta {
            text-align: center;
            color: #ccc;
            font-size: 0.9em;
            margin-bottom: 20px;
        }

        .contenu {
            background: rgba(255, 255, 255, 0.08);
            padding: 25px;
            border-radius: 15px;
            max-height: 400px;           /* hauteur fixe pour scroll */
            overflow-y: auto;            /* scroll vertical */
            overflow-wrap: break-word;   /* coupe les mots trop longs */
            word-break: break-word;      /* sécurité supplémentaire */
            line-height: 1.7em;
            font-size: 1.1em;
            text-align: justify;

            /* Scrollbar esthétique */
            scrollbar-width: thin;
            scrollbar-color: #00e6e6 transparent;
        }

        .contenu::-webkit-scrollbar {
            width: 8px;
        }

        .contenu::-webkit-scrollbar-thumb {
            background: #00e6e6;
            border-radius: 10px;
        }

        .contenu::-webkit-scrollbar-track {
            background: transparent;
        }

        .back {
            text-align: center;
            margin-top: 30px;
        }

        .back a {
            color: #fff;
            background: #00bcd4;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .back a:hover {
            background: #00e6e6;
            box-shadow: 0 0 12px #00e6e6;
            color: #000;
        }
    </style>
</head>
<body>
    <header>🗞️ Journal en ligne</header>

    <div class="container">
        <h1><?= htmlspecialchars($article['titre']) ?></h1>
        <div class="meta">
            Publié le <?= date('d/m/Y', strtotime($article['date_publication'])) ?>
        </div>

        <div class="contenu">
            <?= nl2br(htmlspecialchars($article['contenu'])) ?>
        </div>

        <div class="back">
            <a href="index.php">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>

