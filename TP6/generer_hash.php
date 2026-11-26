<?php
$passwords = ['Admin@2025', 'Etudiant@2025'];
echo "<pre>";
foreach ($passwords as $p) {
    echo "Password: $p\nHash: " . password_hash($p, PASSWORD_DEFAULT) . "\n\n";
}
echo "</pre>";