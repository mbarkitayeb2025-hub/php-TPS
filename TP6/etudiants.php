<?php
require_once __DIR__ . '/auth.php';
protegerPage(); 
require_once __DIR__ . '/connexion_bdd.php'; 
require_once __DIR__ . '/fonctions.php';

$etudiants = recupererEtudiants($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des étudiants</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Liste des étudiants</h1>
    <p><a href="ajouter.php">Ajouter</a> | <a href="rechercher.php">Rechercher</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nom</th><th>Prénom</th><th>Âge</th>
                <th>Formation</th><th>Moyenne</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($etudiants as $et): ?>
            <tr>
                <td><?= (int) $et['id'] ?></td>
                <td><?= e($et['nom']) ?></td>
                <td><?= e($et['prenom']) ?></td>
                <td><?= (int) $et['age'] ?></td>
                <td><?= e($et['formation']) ?></td>
                <td><?= e((string) $et['moyenne']) ?></td>
                <td>
                    <a href="modifier.php?id=<?= (int) $et['id'] ?>">Modifier</a>
                    <form method="POST" action="supprimer.php" style="display:inline"
                          onsubmit="return confirm('Supprimer cet étudiant ?');">
                        <input type="hidden" name="id" value="<?= (int) $et['id'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>