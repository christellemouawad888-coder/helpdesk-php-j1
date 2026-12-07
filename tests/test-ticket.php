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