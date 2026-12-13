<?php

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Services\TicketService;

require_once __DIR__ . '/../vendor/autoload.php';

$password = getenv('HELPDESK_TEST_PASSWORD');

if ($password === false || $password === '') {
    fwrite(STDERR, "Définis le mot de passe de test dans PowerShell.\n");
    exit(1);
}

$users = new UserRepository();
$auth = new AuthService($users);
$user = $auth->authenticate('camille@example.test', $password);

assert($user !== null);
assert($auth->authenticate('inconnu@example.test', $password) === null);
assert($auth->authenticate('camille@example.test', 'incorrect-' . $password) === null);

$repository = new TicketRepository();
$controller = new TicketController(new TicketService($repository, $users));
$id = $controller->create("L'écran reste noir", 'Le PC ne démarre plus.', 'normal', $user);

try {
    $ticket = $controller->show($id, $user);
    assert($ticket['title'] === "L'écran reste noir");
    assert($ticket['status'] === 'open');

    $controller->update($id, 'Écran réparé', 'Le PC démarre à nouveau.', 'high', 'closed', $user);
    $ticket = $controller->show($id, $user);
    assert($ticket['title'] === 'Écran réparé');
    assert($ticket['priority'] === 'high');
    assert($ticket['status'] === 'closed');

    $cases = [
        ['', 'Description valide', 'normal'],
        ['Écran noir', 'Court', 'normal'],
        ['Écran noir', 'Description valide', 'autre'],
    ];

    foreach ($cases as [$title, $description, $priority]) {
        try {
            $controller->create($title, $description, $priority, $user);
            assert(false, 'Le service aurait dû refuser les données.');
        } catch (InvalidArgumentException $exception) {
            echo $exception->getMessage() . "\n";
        }
    }
} finally {
    $deleted = $controller->delete($id, $user);
    assert($deleted);
}

assert($repository->findById($id) === null);
echo "Tests CRUD et authentification terminés.\n";