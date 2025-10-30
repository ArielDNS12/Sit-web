<?php
require 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            // Ajouter l'utilisateur
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $hashedPassword]);
            $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - Journal en ligne</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

/* FOND NARUTO */
body {
    font-family: 'Roboto', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    background: url('nuc.gif') no-repeat center center/cover;
    color: #fff;
}

/* FORMULAIRE */
.register-container {
    background: rgba(0,0,0,0.7);
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    width: 350px;
    text-align: center;
    opacity: 0;
    animation: fadeInUp 0.8s ease forwards;
}

@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

/* TITRE */
.register-container h2 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 25px;
    font-size: 2rem;
    color: #ff6f61;
    text-shadow: 0 0 8px #ff6f61;
}

/* CHAMPS INPUT */
.register-container input[type="text"],
.register-container input[type="email"],
.register-container input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    font-size: 1rem;
    background: #2a2a2a;
    color: #fff;
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
}

.register-container input:focus {
    box-shadow: 0 0 12px #ff6f61;
    background: #333;
    transform: scale(1.02);
}

/* BOUTON */
.register-container button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 50px;
    background: #ff6f61;
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
}

.register-container button:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(255,111,97,0.7);
    animation: pulse 0.6s infinite alternate;
}

@keyframes pulse {
    0% { box-shadow: 0 0 20px rgba(255,111,97,0.7); }
    100% { box-shadow: 0 0 30px rgba(255,111,97,1); }
}

/* MESSAGES */
.error { color: #ff4d4d; margin-top: 10px; font-size: 0.9rem; }
.success { color: #4dff88; margin-top: 10px; font-size: 0.9rem; }

.register-container p a {
    color: #ffd700;
    text-decoration: none;
    font-weight: bold;
}
.register-container p a:hover { text-decoration: underline; }

@media(max-width: 400px){
    .register-container { width: 90%; padding: 30px 20px; }
}
</style>
</head>
<body>

<div class="register-container">
    <h2>Inscription</h2>
    <form method="post">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>
        <button type="submit">S'inscrire</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
        <p><a href="login.php">Se connecter</a></p>
    <?php endif; ?>

    <p>Déjà un compte ? <a href="login.php">Connexion</a></p>
</div>

</body>
</html>
