<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';
protegerAdmin();

$erreurs = []; $username = ''; $role = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($username === '') $erreurs[] = "Nom obligatoire.";
    if (strlen($password) < 8) $erreurs[] = "Mot de passe: 8 caractères min.";

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE username = :u");
        $stmt->execute(['u' => $username]);
        if ($stmt->fetchColumn() > 0) {
            $erreurs[] = "Déjà utilisé.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password_hash, role) VALUES (:u, :h, :r)");
            $stmt->execute(['u' => $username, 'h' => $hash, 'r' => $role]);
            redirect('utilisateurs.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Créer un utilisateur</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
        <h1>Créer un utilisateur</h1>
        <?php foreach ($erreurs as $e): ?><div class="alert error"><?= e($e) ?></div><?php endforeach; ?>
        <form method="POST">
            <label>Nom d'utilisateur : <input type="text" name="username" value="<?= e($username) ?>" required></label>
            <label>Mot de passe : <input type="password" name="password" required></label>
            <label>Rôle : 
                <select name="role">
                    <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Utilisateur</option>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                </select>
            </label>
            <button type="submit">Créer</button>
        </form>
        <p><a href="utilisateurs.php">← Retour</a></p>
    </div>
</body>
</html>