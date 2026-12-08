<?php
require_once __DIR__ . '/src/Ticket.php';
$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Le PC ne s'allume pas",
    "haute",
    "ouvert"
);
$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Le PC ne se connecte pas au Wi-Fi",
    "normale",
    "ouvert"
);
$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "La boîte mail ne s'ouvre pas",
    "critique",
    "ouvert"
);
echo "Avant les modifications\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();
$ticket1->changePriority("critique");
$ticket2->changeTitle("Connexion Wi-Fi indisponible");
$ticket3->close();
echo "\nAprès les modifications\n";
$ticket1->display();
$ticket2->display();
$ticket3->display();