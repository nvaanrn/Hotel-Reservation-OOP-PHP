<?php
namespace App\Model;

class Admin extends User {
    private string $position;

    public function __construct(string $name, string $email, string $position = "Manager") {
        parent::__construct($name, $email);
        $this->position = $position;
    }

    public function getPosition(): string {
        return $this->position;
    }

    public function getRole(): string {
        return "Admin";
    }
}
