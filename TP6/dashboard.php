<?php
require_once __DIR__ . '/auth.php';
protegerPage();
$u = utilisateurCourant();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Tableau de bord</title><link rel="stylesheet" href="css/style.css"></head>
<body>
    <div class="container">
        <h1>Tableau de bord</h1>
        <p>Bienvenue, <strong><?= e($u['username']) ?></strong></p>
        <p>Rôle : <span class="badge"><?= e($u['role']) ?></span></p>
        <ul>
            <li><a href="etudiants.php">Gestion des étudiants</a></li>
            <?php if (estAdmin()): ?>
                <li><a href="admin.php">Administration</a></li>
                <li><a href="utilisateurs.php">Gestion des utilisateurs</a></li>
            <?php endif; ?>
            <li><a href="deconnexion.php" style="color:red">Se déconnecter</a></li>
        </ul>
    </div>
</body>
</html>