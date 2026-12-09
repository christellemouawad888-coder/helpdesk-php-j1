<?php
require_once __DIR__ . '/demo_relations.php';
function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage();
}
assert($ticket instanceof NotifiableInterface);
assert($comment1 instanceof NotifiableInterface);
assert($ticket->getNotificationMessage() !== '');
assert($comment1->getNotificationMessage() !== '');
$items = [$ticket, $comment1];
foreach ($items as $item) {
    displayNotification($item);
    echo "\n";
}