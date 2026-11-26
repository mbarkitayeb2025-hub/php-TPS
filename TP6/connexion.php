<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

if (estConnecte()) redirect('dashboard.php');

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $sql = "SELECT id, username, password_hash, role, actif FROM utilisateurs WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && (int)$utilisateur['actif'] === 1 && password_verify($password, $utilisateur['password_hash'])) {
            session_regenerate_id(true); 
            $_SESSION['connecte'] = true;
            $_SESSION['user_id'] = (int)$utilisateur['id'];
            $_SESSION['username'] = $utilisateur['username'];
            $_SESSION['role'] = $utilisateur['role'];
            redirect('dashboard.php');
        } else {
            $erreur = "Identifiants incorrects.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Connexion</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
        <h1>Connexion</h1>
        <?php if ($erreur): ?><div class="alert error"><?= e($erreur) ?></div><?php endif; ?>
        <form method="POST">
            <label>Nom d'utilisateur : <input type="text" name="username" required></label>
            <label>Mot de passe : <input type="password" name="password" required></label>
            <button type="submit">Se connecter</button>
        </form>
        <p><a href="inscription.php">Créer un compte</a></p>
    </div>
</body>
</html>