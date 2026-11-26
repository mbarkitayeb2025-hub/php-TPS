<?php
require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/fonctions.php';

$nomRecherche = trim($_GET['nom'] ?? '');
$etudiants = [];

if ($nomRecherche !== '') {
    $sql = "SELECT id, nom, prenom, age, formation, moyenne
            FROM etudiants
            WHERE nom LIKE :nom
            ORDER BY nom, prenom";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nom' => '%' . $nomRecherche . '%']);
    $etudiants = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Rechercher</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
    <h1>Rechercher un étudiant</h1>
    <form method="GET">
        <label>Nom : <input type="text" name="nom" value="<?= e($nomRecherche) ?>"></label>
        <button type="submit">Rechercher</button>
    </form>

    <?php if ($nomRecherche !== ''): ?>
        <?php if (empty($etudiants)): ?>
            <p>Aucun étudiant ne correspond à « <?= e($nomRecherche) ?> ».</p>
        <?php else: ?>
            <table>
                <thead><tr>
                    <th>ID</th><th>Nom</th><th>Prénom</th><th>Âge</th>
                    <th>Formation</th><th>Moyenne</th>
                </tr></thead>
                <tbody>
                <?php foreach ($etudiants as $et): ?>
                    <tr>
                        <td><?= (int) $et['id'] ?></td>
                        <td><?= e($et['nom']) ?></td>
                        <td><?= e($et['prenom']) ?></td>
                        <td><?= (int) $et['age'] ?></td>
                        <td><?= e($et['formation']) ?></td>
                        <td><?= e((string) $et['moyenne']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="liste.php">Retour</a></p>
</body>
</html>