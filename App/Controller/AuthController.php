<?php
namespace App\Controller;

use App\Model\UserAccount;

class AuthController {
    private string $file = 'Storage/users.json';
    private array $users = [];

    public function __construct() {
        if (file_exists($this->file)) {
            $json = json_decode(file_get_contents($this->file), true);
            foreach ($json as $item) {
                $this->users[] = UserAccount::fromArray($item);
            }
        }
    }

    public function register(string $username, string $password): bool {
        foreach ($this->users as $user) {
            if ($user->getUsername() === $username) {
                return false; // username sudah ada
            }
        }

        $newUser = new UserAccount($username, $password);
        $this->users[] = $newUser;
        $this->save();
        return true;
    }

    public function login(string $username, string $password): bool {
        foreach ($this->users as $user) {
            if ($user->getUsername() === $username && $user->verifyPassword($password)) {
                $_SESSION['user'] = $username;
                return true;
            }
        }
        return false;
    }

    public function logout(): void {
        session_destroy();
    }

    private function save(): void {
        $data = array_map(fn($u) => $u->toArray(), $this->users);
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }
}
