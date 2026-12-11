<?php
use App\Entities\Client;
use App\Entities\Ticket;
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Client.php';
$user = new Client(1, "Alice", "Martin", "alice@example.test");
$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC ne démarre pas",
    "haute",
    "ouvert",
    $user
);
$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "La messagerie ne s'ouvre pas",
    "normale",
    "ouvert",
    $user
);
echo $ticket1->getTitle();
echo $ticket2->getTitle();
echo "\n";

$ticket3 = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne répond plus",
    "normale",
    "ouvert",
    $user
);
$ticket3->display();
$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();
$ticket3->display();
try {
    $ticket3->changePriority("urgente++");
    echo "Le test a échoué.\n";
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}
try {
    $ticket3->changeTitle("");
    echo "Le test a échoué.\n";
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}
$ticket3->changePriority("critique");
echo $ticket3->getPriority() . "\n";
try {
    echo $ticket3->priority;
} catch (Error $erreur) {
    echo "Accès direct à la priorité refusé.\n";
}