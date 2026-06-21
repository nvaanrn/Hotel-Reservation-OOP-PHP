<?php
namespace App\Model;

class UserAccount {
    private string $username;
    private string $password; // disimpan dalam bentuk hash

    public function __construct(string $username, string $password, bool $isHashed = false) {
        $this->username = $username;
        $this->password = $isHashed ? $password : password_hash($password, PASSWORD_DEFAULT);
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function verifyPassword(string $password): bool {
        return password_verify($password, $this->password);
    }

    public function toArray(): array {
        return [
            'username' => $this->username,
            'password' => $this->password
        ];
    }

    public static function fromArray(array $data): self {
        return new self($data['username'], $data['password'], true);
    }
}
