<?php
require_once __DIR__ . '/auth.php';
protegerPage(); 
require_once __DIR__ . '/connexion_bdd.php'; 
require_once __DIR__ . '/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Méthode non autorisée. Utilisez le bouton Supprimer.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    exit("Identifiant invalide.");
}

$stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
$stmt->execute(['id' => $id]);

redirect('etudiants.php');