<?php
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);
$user = new Client(1, "Alice", "Martin", "alice@example.test");
$ticket = $ticketService->createTicket(
    "Ordinateur en panne",
    "Le poste ne démarre plus.",
    $user
);
echo "Avant la fermeture\n";
$ticket->display();
$ticketService->closeTicket($ticket->getId());
echo "\nAprès la fermeture\n";
$ticket->display();