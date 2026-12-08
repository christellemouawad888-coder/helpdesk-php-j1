<?php
class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];
        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }
        $this->id = $id;
        $this->description = $description;
        $this->status = $status;
        $this->changeTitle($title);
        $this->changePriority($priority);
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
            'critique'
        ];
        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException(
                'Priorite invalide.'
            );
        }
        $this->priority = $priority;
    }
    public function close(): void
    {
        $this->status = "ferme";
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getPriority(): string
    {
        return $this->priority;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
}