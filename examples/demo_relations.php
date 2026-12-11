<?php
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
$user = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(
    2,
    "Paul",
    "Dupont",
    "paul@example.test",
    "Matériel informatique"
);
$ticket = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC ne s'allume pas",
    "haute",
    "ouvert",
    $user
);
assert($ticket->getAssignedTechnician() === null);
$ticket->assignTo($technician);
$comment1 = new Comment("Le PC ne démarre plus depuis ce matin.");
$comment2 = new Comment("Je vais vérifier le câble d'alimentation.");
$ticket->addComment($comment1);
$ticket->addComment($comment2);
$ticket->display();
echo "Créateur : " . $ticket->getCreator()->getFullName() . "\n";
echo "Technicien : " . $ticket->getAssignedTechnician()->getFullName() . "\n";
foreach ($ticket->getComments() as $comment) {
    echo $comment->getMessage() . "\n";
}
assert($ticket->getCreator() === $user);
assert($ticket->getAssignedTechnician() === $technician);
assert(count($ticket->getComments()) === 2);
assert($ticket->getComments() === [$comment1, $comment2]);
$ticket->unassign();
assert($ticket->getAssignedTechnician() === null);