<?php
use App\Database\Database;
require_once __DIR__ . '/../vendor/autoload.php';
$pdo = Database::getConnection();
assert($pdo === Database::getConnection());
echo "Connexion MySQL réussie.\n";