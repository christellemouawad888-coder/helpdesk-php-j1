<?php
namespace App\Entities;
abstract class User
{
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $email;
    public function __construct(
        int $id,
        string $firstName,
        string $lastName,
        string $email
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function getFullName(): string
    {
        return $this->firstName . " " . $this->lastName;
    }
    public function getName(): string
    {
        return $this->getFullName();
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getDisplayName(): string
    {
        return $this->getName();
    }
    abstract public function getRole(): string;
}