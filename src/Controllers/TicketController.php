<?php
namespace App\Controllers;
use App\Entities\User;
use App\Services\TicketService;
use InvalidArgumentException;
class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }
    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }
    public function show(int $id): array
    {
        try {
            $ticket = $this->ticketService->getTicket($id);
            return ['ticket' => $ticket];
        } catch (InvalidArgumentException $exception) {
            return ['erreur' => $exception->getMessage()];
        }
    }
    public function create(string $title, string $description, User $user): array
    {
        try {
            $ticket = $this->ticketService->createTicket($title, $description, $user);
            return ['ticket' => $ticket];
        } catch (InvalidArgumentException $exception) {
            return ['erreur' => $exception->getMessage()];
        }
    }
    public function close(int $id): array
    {
        try {
            $ticket = $this->ticketService->closeTicket($id);
            return ['ticket' => $ticket];
        } catch (InvalidArgumentException $exception) {
            return ['erreur' => $exception->getMessage()];
        }
    }
}