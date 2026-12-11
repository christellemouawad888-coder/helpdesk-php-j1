<?php
use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
require_once __DIR__ . '/../vendor/autoload.php';
$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);
$user = new Client(1, "Alice", "Martin", "alice@example.test");
$premier = $controller->create(
    "Écran noir au démarrage",
    "L'écran reste noir quand j'allume le PC.",
    $user
);
$controller->create(
    "Problème de messagerie",
    "Je ne peux pas ouvrir ma boîte mail.",
    $user
);
$id = $premier['ticket']->getId();
echo "Liste des tickets\n";
foreach ($controller->index() as $ticket) {
    $ticket->display();
    echo "\n";
}
echo "Détail du premier ticket\n";
$detail = $controller->show($id);
$detail['ticket']->display();
$controller->close($id);
echo "\nListe après la fermeture\n";
foreach ($controller->index() as $ticket) {
    $ticket->display();
    echo "\n";
}
$detail = $controller->show($id);
assert($detail['ticket']->getStatus() === 'ferme');
$resultat = $controller->close($id);
assert(isset($resultat['erreur']));
echo $resultat['erreur'] . "\n";