<?php
namespace App\Controller;

use App\Model\Room;

class RoomController {
    private string $file = 'Storage/rooms.json';
    private array $rooms = [];

    public function __construct() {
        if (file_exists($this->file)) {
            $json = json_decode(file_get_contents($this->file), true);
            foreach ($json as $item) {
                $this->rooms[] = new Room(
                    $item['roomNumber'],
                    $item['type'],
                    $item['price'],
                    $item['available']
                );
            }
        }
    }

    public function getAll(): array {
        return $this->rooms;
    }

    public function getByIndex(int $index): ?Room {
        return $this->rooms[$index] ?? null;
    }

    public function add(Room $room): void {
        $this->rooms[] = $room;
        $this->save();
    }

    public function update(int $index, Room $room): void {
        if (isset($this->rooms[$index])) {
            $this->rooms[$index] = $room;
            $this->save();
        }
    }

    public function delete(int $index): void {
        if (isset($this->rooms[$index])) {
            unset($this->rooms[$index]);
            $this->rooms = array_values($this->rooms);
            $this->save();
        }
    }

    private function save(): void {
        $data = array_map(fn($r) => [
            'roomNumber' => $r->getRoomNumber(),
            'type' => $r->getType(),
            'price' => $r->getPrice(),
            'available' => $r->isAvailable()
        ], $this->rooms);

        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }
}
