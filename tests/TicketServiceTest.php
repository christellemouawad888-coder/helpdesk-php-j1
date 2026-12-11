<?php
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$user = new Client(1, "Alice", "Martin", "alice@example.test");
$ticket = $service->createTicket("Ordinateur en panne", "Le PC ne démarre plus", $user);
$id = $ticket->getId();
assert($repository->findById($id) === $ticket);
assert($ticket->getStatus() === 'ouvert');
try {
    $service->createTicket("", "Le PC ne démarre plus", $user);
    assert(false, "Le service aurait dû refuser le titre vide.");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}
$ticketFerme = $service->closeTicket($id);
assert($ticketFerme->getStatus() === 'ferme');
try {
    $service->closeTicket($id);
    assert(false, "Le service aurait dû refuser la deuxième fermeture.");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}
try {
    $service->getTicket(99);
    assert(false, "Le service aurait dû signaler que le ticket est introuvable.");
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . "\n";
}
echo "Tests du service terminés.\n";