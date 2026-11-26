<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';
protegerAdmin();

$stmt = $pdo->query("SELECT id, username, role, actif, created_at FROM utilisateurs ORDER BY username");
$utilisateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Gestion des utilisateurs</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
        <h1>Gestion des utilisateurs</h1>
        <p><a href="dashboard.php">← Retour</a> | <a href="utilisateur-creer.php">Créer un utilisateur</a></p>
        <table>
            <thead><tr><th>ID</th><th>Nom</th><th>Rôle</th><th>Statut</th><th>Créé le</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td><?= (int) $u['id'] ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><span class="badge badge-<?= $u['role'] ?>"><?= e($u['role']) ?></span></td>
                    <td><?= $u['actif'] ? 'Actif' : 'Inactif' ?></td>
                    <td><?= e($u['created_at']) ?></td>
                    <td>
                        <a href="utilisateur-modifier.php?id=<?= (int) $u['id'] ?>">Modifier</a>
                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                        <form method="POST" action="utilisateur-supprimer.php" style="display:inline" onsubmit="return confirm('Supprimer ?');">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="btn-danger">Supprimer</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>