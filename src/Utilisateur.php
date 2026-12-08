<?php
class Utilisateur
{
    public int $id;
    public string $firstName;
    public string $lastName;
    public string $email;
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
    public function getFullName(): string
    {
        return $this->firstName . " " . $this->lastName;
    }
}