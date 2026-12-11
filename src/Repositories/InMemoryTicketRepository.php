<?php
namespace App\Repositories;
use App\Entities\Ticket;
require_once __DIR__ . '/TicketRepositoryInterface.php';
class InMemoryTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];
    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;
        return $ticket;
    }
    public function findById(int $id): ?Ticket
    {
        if (isset($this->tickets[$id])) {
            return $this->tickets[$id];
        }
        return null;
    }
    public function findAll(): array
    {
        return $this->tickets;
    }
    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }
        unset($this->tickets[$id]);
        return true;
    }
}