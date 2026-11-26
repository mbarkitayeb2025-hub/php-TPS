<?php

$configFile = __DIR__ . '/config.local.php';
if (!file_exists($configFile)) {
    exit("Fichier config.local.php manquant. Copiez config.example.php vers config.local.php.");
}
$config = require $configFile;

$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, 
    ]);
} catch (PDOException $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    exit("Impossible de se connecter à la base de données.");
}