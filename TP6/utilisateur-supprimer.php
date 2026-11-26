<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/connexion_bdd.php';
protegerAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit("Méthode non autorisée.");

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) exit("ID invalide.");
if ($id === $_SESSION['user_id']) exit("Vous ne pouvez pas supprimer votre propre compte.");

$stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $id]);

redirect('utilisateurs.php');