<?php
namespace App\Model;

use App\Model\RoomFactory;

class RoomList {
    private array $rooms = [];

    public function __construct() {
        // Gunakan RoomFactory untuk membuat kamar dari tipe tertentu
        $this->rooms = [
            RoomFactory::create('Standar', 101, true),
            RoomFactory::create('Deluxe', 102, true),
            RoomFactory::create('Suite', 103, true),
        ];
    }

    public function getAllRooms(): array {
        return $this->rooms;
    }

    public function getRoomByNumber(int $number): ?Room {
        foreach ($this->rooms as $room) {
            if ($room->getRoomNumber() === $number) {
                return $room;
            }
        }
        return null;
    }
}
