<?php
namespace App\Entities;
use App\Contract\NotifiableInterface;
require_once __DIR__ . '/../Contract/NotifiableInterface.php';
class Comment implements NotifiableInterface
{
    private string $message;
    public function __construct(string $message)
    {
        $this->message = $message;
    }
    public function getMessage(): string
    {
        return $this->message;
    }
    public function getNotificationMessage(): string
    {
        return "Nouveau commentaire : " . $this->message;
    }
}