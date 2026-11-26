<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';

if (estConnecte()) redirect('dashboard.php');

$erreurs = []; $succes = ''; $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($username === '') $erreurs[] = "Le nom d'utilisateur est obligatoire.";
    elseif (strlen($username) < 3) $erreurs[] = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
    if (strlen($password) < 8) $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    if ($password !== $confirmation) $erreurs[] = "Les deux mots de passe ne correspondent pas.";

    if (count($erreurs) === 0) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE username = :username");
        $stmt->execute(['username' => $username]);
        if ((int) $stmt->fetchColumn() > 0) {
            $erreurs[] = "Ce nom d'utilisateur est déjà utilisé.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password_hash, role) VALUES (:username, :hash, 'user')");
            $stmt->execute(['username' => $username, 'hash' => $hash]);
            $succes = "Compte créé. Vous pouvez vous connecter.";
            $username = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Inscription</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
        <h1>Créer un compte</h1>
        <?php foreach ($erreurs as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
        <?php if ($succes): ?><div class="alert success"><?= e($succes) ?></div><?php endif; ?>
        <form method="POST">
            <label>Nom d'utilisateur : <input type="text" name="username" value="<?= e($username) ?>" required></label>
            <label>Mot de passe : <input type="password" name="password" required></label>
            <label>Confirmation : <input type="password" name="confirmation" required></label>
            <button type="submit">S'inscrire</button>
        </form>
        <p><a href="connexion.php">Déjà un compte ? Se connecter</a></p>
    </div>
</body>
</html>