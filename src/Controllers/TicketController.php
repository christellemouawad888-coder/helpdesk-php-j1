<?php
namespace App\Controllers;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Services\TicketService;
class TicketController
{
    public function __construct(private TicketService $service)
    {
    }
    public function index(array $user): array
    {
        return $this->service->getTickets($user);
    }
    public function show(int $id, array $user): array
    {
        return $this->service->getTicket($id, $user);
    }
    public function create(string $title, string $description, string $priority, array $user): int
    {
        $creator = new Client(
            (int) $user['id'],
            $user['firstname'],
            $user['lastname'],
            $user['email']
        );
        $ticket = new Ticket(0, $title, $description, $priority, 'open', $creator);
        return $this->service->createTicket($ticket);
    }
    public function update(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        array $user
    ): void {
        $this->service->updateTicket($id, $title, $description, $priority, $status, $user);
    }
    public function delete(int $id, array $user): bool
    {
        return $this->service->deleteTicket($id, $user);
    }
}