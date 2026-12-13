<?php

use App\Database\Database;

require_once __DIR__ . '/../vendor/autoload.php';

$password = getenv('HELPDESK_TEST_PASSWORD');

if ($password === false || $password === '') {
    fwrite(STDERR, "Choisis un mot de passe de test dans PowerShell.\n");
    exit(1);
}

$pdo = Database::getConnection();
$hash = password_hash($password, PASSWORD_DEFAULT);

$statement = $pdo->prepare(
    'INSERT INTO users (firstname, lastname, email, password)
     VALUES (:firstname, :lastname, :email, :password)
     ON DUPLICATE KEY UPDATE password = :updated_password'
);
$statement->execute([
    'firstname' => 'Camille',
    'lastname' => 'Test',
    'email' => 'camille@example.test',
    'password' => $hash,
    'updated_password' => $hash,
]);

echo "Compte de test prêt : camille@example.test\n";