<?php
require_once __DIR__ . '/auth.php';
protegerPage(); 
require_once __DIR__ . '/connexion_bdd.php'; 
require_once __DIR__ . '/fonctions.php';

$erreurs = [];
$valeurs = ['nom' => '', 'prenom' => '', 'age' => '', 'formation' => '', 'moyenne' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erreurs, $valeurs] = validerEtudiant($_POST);

    if (empty($erreurs)) {
        $sql = "INSERT INTO etudiants (nom, prenom, age, formation, moyenne)
                VALUES (:nom, :prenom, :age, :formation, :moyenne)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($valeurs);
        redirect('etudiants.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter un étudiant</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
    <h1>Ajouter un étudiant</h1>

    <?php if ($erreurs): ?>
        <ul class="erreurs">
        <?php foreach ($erreurs as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        <label>Nom : <input type="text" name="nom" value="<?= e($valeurs['nom']) ?>" required></label>
        <label>Prénom : <input type="text" name="prenom" value="<?= e($valeurs['prenom']) ?>" required></label>
        <label>Âge : <input type="number" name="age" min="16" max="100" value="<?= e((string) $valeurs['age']) ?>" required></label>
        <label>Formation : <input type="text" name="formation" value="<?= e($valeurs['formation']) ?>" required></label>
        <label>Moyenne : <input type="number" name="moyenne" min="0" max="20" step="0.01" value="<?= e((string) $valeurs['moyenne']) ?>" required></label>
        <button type="submit">Ajouter</button>
    </form>
    <p><a href="etudiants.php">Retour</a></p>
</body>
</html>