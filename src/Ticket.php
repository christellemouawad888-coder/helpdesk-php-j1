<?php
class Ticket
{
    public int $id;
    public string $title;
    public string $description;
    public string $priority;
    public string $status;
    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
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
        $this->title = $newTitle;
    }
    public function changePriority(string $priority): void
    {
        $this->priority = $priority;
    }
    public function close(): void
    {
        $this->status = "ferme";
    }
}