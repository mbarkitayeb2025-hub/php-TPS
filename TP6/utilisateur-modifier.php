<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';
protegerAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) exit("ID invalide.");

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $id]);
$u = $stmt->fetch();
if (!$u) exit("Introuvable.");

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'user';
    $actif = isset($_POST['actif']) ? 1 : 0;

    if ($u['id'] === $_SESSION['user_id']) {
        if ($role !== 'admin') $erreurs[] = "Vous ne pouvez pas retirer votre propre rôle admin.";
        if ($actif === 0) $erreurs[] = "Vous ne pouvez pas désactiver votre compte.";
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET role = :r, actif = :a WHERE id = :id");
        $stmt->execute(['r' => $role, 'a' => $actif, 'id' => $id]);
        redirect('utilisateurs.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
        <h1>Modifier <?= e($u['username']) ?></h1>
        <?php foreach ($erreurs as $e): ?><div class="alert error"><?= e($e) ?></div><?php endforeach; ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
            <label>Rôle : 
                <select name="role">
                    <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>Utilisateur</option>
                    <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                </select>
            </label>
            <label><input type="checkbox" name="actif" value="1" <?= $u['actif'] ? 'checked' : '' ?>> Compte actif</label>
            <button type="submit">Enregistrer</button>
        </form>
        <p><a href="utilisateurs.php">← Retour</a></p>
    </div>
</body>
</html>