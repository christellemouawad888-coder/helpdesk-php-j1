<?php
namespace App\Services;
use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use InvalidArgumentException;
class TicketService
{
    public function __construct(
        private TicketRepository $repository,
        private UserRepository $users
    ) {
    }
    public function createTicket(Ticket $ticket): int
    {
        $this->validate($ticket);
        if ($ticket->getStatus() !== 'open') {
            throw new InvalidArgumentException('Un nouveau ticket doit être ouvert.');
        }
        if (!$this->users->exists($ticket->getUserId())) {
            throw new InvalidArgumentException('Demandeur introuvable.');
        }
        return $this->repository->create($ticket);
    }
    public function getTickets(array $user): array
    {
        if ($user['role'] === 'user') {
            return $this->repository->findByUserId((int) $user['id']);
        }
        $tickets = [];
        foreach ($this->repository->findAll() as $ticket) {
            if ($this->canView($ticket, $user)) {
                $tickets[] = $ticket;
            }
        }
        return $tickets;
    }
    public function getTicket(int $id, array $user): array
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null || !$this->canView($ticket, $user)) {
            throw new InvalidArgumentException('Ticket introuvable ou accès refusé.');
        }
        return $ticket;
    }
    public function updateTicket(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        array $user
    ): void {
        $current = $this->getEditableTicket($id, $user);
        $author = $this->users->findById((int) $current['user_id']);
        if ($author === null) {
            throw new InvalidArgumentException('Demandeur introuvable.');
        }
        $creator = new Client(
            (int) $author['id'],
            $author['firstname'],
            $author['lastname'],
            $author['email']
        );
        $ticket = new Ticket($id, $title, $description, $priority, $status, $creator);
        $this->validate($ticket);
        $this->repository->update($ticket);
    }
    public function deleteTicket(int $id, array $user): bool
    {
        $this->getEditableTicket($id, $user);
        return $this->repository->delete($id);
    }
    private function validate(Ticket $ticket): void
    {
        if (trim($ticket->getTitle()) === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }
        if (preg_match('/\A.{1,180}\z/us', $ticket->getTitle()) !== 1) {
            throw new InvalidArgumentException('Le titre doit faire au plus 180 caractères.');
        }
        if (strlen(trim($ticket->getDescription())) < 10) {
            throw new InvalidArgumentException('La description est trop courte.');
        }
        if (!in_array($ticket->getPriority(), ['low', 'normal', 'high', 'urgent'], true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }
        if (!in_array($ticket->getStatus(), ['open', 'in_progress', 'waiting', 'closed'], true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }
    }
    private function canView(array $ticket, array $user): bool
    {
        return (int) $ticket['user_id'] === (int) $user['id']
            || $user['role'] === 'admin'
            || ($user['role'] === 'technician' && $ticket['status'] !== 'closed');
    }
    private function getEditableTicket(int $id, array $user): array
    {
        $ticket = $this->getTicket($id, $user);
        if ($user['role'] !== 'admin' && (int) $ticket['user_id'] !== (int) $user['id']) {
            throw new InvalidArgumentException('Action non autorisée.');
        }
        return $ticket;
    }
}
