<?php
require_once __DIR__ . '/auth.php';
protegerPage(); 
require_once __DIR__ . '/connexion_bdd.php'; 
require_once __DIR__ . '/fonctions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id) {
    exit("Identifiant invalide.");
}

$etudiant = recupererEtudiant($pdo, $id);
if (!$etudiant) {
    exit("Étudiant introuvable.");
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erreurs, $valeurs] = validerEtudiant($_POST);

    if (empty($erreurs)) {
        $sql = "UPDATE etudiants
                SET nom = :nom, prenom = :prenom, age = :age,
                    formation = :formation, moyenne = :moyenne
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($valeurs + ['id' => $id]);
        redirect('etudiants.php');
    }

    $etudiant = array_merge($etudiant, $valeurs);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
    <h1>Modifier l'étudiant #<?= (int) $etudiant['id'] ?></h1>

    <?php if ($erreurs): ?>
        <ul class="erreurs">
        <?php foreach ($erreurs as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= (int) $etudiant['id'] ?>">
        <label>Nom : <input type="text" name="nom" value="<?= e($etudiant['nom']) ?>" required></label>
        <label>Prénom : <input type="text" name="prenom" value="<?= e($etudiant['prenom']) ?>" required></label>
        <label>Âge : <input type="number" name="age" min="16" max="100" value="<?= (int) $etudiant['age'] ?>" required></label>
        <label>Formation : <input type="text" name="formation" value="<?= e($etudiant['formation']) ?>" required></label>
        <label>Moyenne : <input type="number" name="moyenne" min="0" max="20" step="0.01" value="<?= e((string) $etudiant['moyenne']) ?>" required></label>
        <button type="submit">Enregistrer</button>
    </form>
    <p><a href="etudiants.php">Retour</a></p>
</body>
</html>