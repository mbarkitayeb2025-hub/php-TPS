<?php

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}


function redirect(string $url): void
{
    header("Location: $url");
    exit;
}


function validerEtudiant(array $data): array
{
    $erreurs = [];

    $nom       = trim($data['nom'] ?? '');
    $prenom    = trim($data['prenom'] ?? '');
    $age       = filter_var($data['age'] ?? '', FILTER_VALIDATE_INT);
    $formation = trim($data['formation'] ?? '');
    $moyenne   = filter_var($data['moyenne'] ?? '', FILTER_VALIDATE_FLOAT);

    if ($nom === '')       $erreurs[] = "Le nom est obligatoire.";
    if ($prenom === '')    $erreurs[] = "Le prénom est obligatoire.";
    if ($age === false || $age < 16) $erreurs[] = "L'âge doit être un entier supérieur ou égal à 16.";
    if ($formation === '') $erreurs[] = "La formation est obligatoire.";
    if ($moyenne === false || $moyenne < 0 || $moyenne > 20) {
        $erreurs[] = "La moyenne doit être un nombre entre 0 et 20.";
    }

    return [$erreurs, compact('nom', 'prenom', 'age', 'formation', 'moyenne')];
}

/** All students, sorted. */
function recupererEtudiants(PDO $pdo): array
{
    $sql = "SELECT id, nom, prenom, age, formation, moyenne
            FROM etudiants
            ORDER BY nom, prenom";
    return $pdo->query($sql)->fetchAll();
}

/** One student or null. */
function recupererEtudiant(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}