<?php
use App\Entities\User;
require_once __DIR__ . '/../examples/demo_inheritance.php';
$userEstAbstrait = false;
try {
    new User(1, "Alice", "Martin", "alice@example.test");
} catch (Error $erreur) {
    $userEstAbstrait = true;
}
assert($userEstAbstrait);