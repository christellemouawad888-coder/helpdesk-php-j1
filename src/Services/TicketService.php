<?php
namespace App\Services;
use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;
class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }
    public function createTicket(string $title, string $description, User $user): Ticket
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }
        if (trim($description) === '') {
            throw new InvalidArgumentException('La description ne peut pas etre vide.');
        }
        $id = 1;
        while ($this->repository->findById($id) !== null) {
            $id++;
        }
        $ticket = new Ticket($id, $title, $description, 'normale', 'ouvert', $user);
        return $this->repository->save($ticket);
    }
    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new InvalidArgumentException('Ticket introuvable.');
        }
        return $ticket;
    }
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }
    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);
        if ($ticket->getStatus() === 'ferme') {
            throw new InvalidArgumentException('Le ticket est deja ferme.');
        }
        $ticket->close();
        return $this->repository->save($ticket);
    }
    public function deleteTicket(int $id): bool
    {
        $supprime = $this->repository->delete($id);
        if (!$supprime) {
            throw new InvalidArgumentException('Ticket introuvable.');
        }
        return $supprime;
    }
}