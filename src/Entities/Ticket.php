<?php
namespace App\Entities;
use InvalidArgumentException;
use App\Contract\NotifiableInterface;
require_once __DIR__ . '/../Contract/NotifiableInterface.php';
class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $allowedStatuses = ['ouvert', 'en_cours', 'ferme', 'open', 'in_progress', 'waiting', 'closed'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->id = $id;
        $this->description = $description;
        $this->status = $status;
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->creator = $creator;
    }
    public function display(): void
    {
        echo "Identifiant : " . $this->id . "\n";
        echo "Titre : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorité : " . $this->priority . "\n";
        echo "État : " . $this->status . "\n";
    }
    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }

        $this->title = $newTitle;
    }
    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique',
            'low',
            'normal',
            'high',
            'urgent'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $priority;
    }
    public function close(): void
    {
        if (in_array($this->status, ['open', 'in_progress', 'waiting', 'closed'], true)) {
            $this->status = 'closed';
        } else {
            $this->status = 'ferme';
        }
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getPriority(): string
    {
        return $this->priority;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getCreator(): User
    {
        return $this->creator;
    }
    public function getUserId(): int
    {
        return $this->creator->getId();
    }
    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }
    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }
    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }
    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }
    public function getComments(): array
    {
        return $this->comments;
    }
    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title
            . '" est actuellement ' . $this->status . ".";
    }
}
