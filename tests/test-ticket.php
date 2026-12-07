<?php
require_once __DIR__ . '/../src/Ticket.php';
$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC ne démarre pas",
    "haute",
    "ouvert"
);
$ticket2 = new Ticket(
      2,
    "Impossible d accéder à la messagerie",
    "La messagerie ne s ouvre pas",
    "normale",
    "ouvert"
);
echo $ticket1->title;
echo $ticket2->title;
echo "\n";
$ticket3 = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne répond plus",
    "normale",
    "ouvert"
);
$ticket3->display();
$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();
$ticket3->display();