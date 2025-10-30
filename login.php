<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Vérifie si l'utilisateur existe
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérifie l'existence + mot de passe haché
    if ($user && isset($user['mot_de_passe']) && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - Journal en ligne</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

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

.login-container {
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

.login-container h2 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 25px;
    font-size: 2rem;
    color: #ff6f61;
    text-shadow: 0 0 8px #ff6f61;
}

.login-container input[type="email"],
.login-container input[type="password"] {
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

.login-container input:focus {
    box-shadow: 0 0 12px #ff6f61;
    background: #333;
    transform: scale(1.02);
}

.login-container button {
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

.login-container button:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(255,111,97,0.7);
    animation: pulse 0.6s infinite alternate;
}

@keyframes pulse {
    0% { box-shadow: 0 0 20px rgba(255,111,97,0.7); }
    100% { box-shadow: 0 0 30px rgba(255,111,97,1); }
}

.error {
    color: #ff4d4d;
    margin-top: 10px;
    font-size: 0.9rem;
}

.login-container p a {
    color: #ffd700;
    text-decoration: none;
    font-weight: bold;
}
.login-container p a:hover { text-decoration: underline; }

@media(max-width: 400px){
    .login-container { width: 90%; padding: 30px 20px; }
}
</style>
</head>
<body>

<div class="login-container">
    <h2>Connexion</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <p>Pas encore de compte ? <a href="register.php">Inscrivez-vous</a></p>
</div>

</body>
</html>
