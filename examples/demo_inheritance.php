<?php
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\User;
require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
$client = new Client(1, "Alice", "Martin", "alice@example.test");
$technician = new Technician(2, "Paul", "Dupont", "paul@example.test", "Matériel informatique");
assert($client instanceof User);
assert($technician instanceof User);
assert($client->getName() === 'Alice Martin');
assert($technician->getName() === 'Paul Dupont');
assert($client->getEmail() === 'alice@example.test');
assert($technician->getEmail() === 'paul@example.test');
assert($client->getRole() === 'Client');
assert($technician->getRole() === 'Technicien');
assert($technician->getSpeciality() === 'Matériel informatique');
echo $client->getRole() . "\n";
echo $technician->getRole() . "\n";