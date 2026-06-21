<?php
namespace App\Model;

use App\Model\Reservation;
use App\Model\Customer;
use App\Model\RoomFactory;

class RoomFactory {
    public static function create(string $type, int $roomNumber, bool $isAvailable = true): Room {
        return match (strtolower($type)) {
            'standar' => new KamarStandar($roomNumber, $isAvailable),
            'deluxe'  => new KamarDeluxe($roomNumber, $isAvailable),
            'suite'   => new KamarSuite($roomNumber, $isAvailable),
            default   => throw new \InvalidArgumentException("Tipe kamar tidak dikenali: $type")
        };
    }
}

class ReservationController {
    private array $reservations = [];
    private string $file;

    public function __construct(string $file = __DIR__ . '/../../Storage/data.json') {
        $this->file = $file;
    }

    public function addReservation(Reservation $reservation): void {
        $this->reservations[] = $reservation;
    }

    public function getReservations(): array {
        return $this->reservations;
    }

    public function updateReservation(int $index, Reservation $updated): void {
        if (isset($this->reservations[$index])) {
            $this->reservations[$index] = $updated;
        }
    }

    public function cancelReservation(int $index): void {
        if (isset($this->reservations[$index])) {
            unset($this->reservations[$index]);
            $this->reservations = array_values($this->reservations);
        }
    }

    public function saveToFile(): void {
        $data = [];

        foreach ($this->reservations as $res) {
            $data[] = [
                'customer' => [
                    'name' => $res->getCustomer()->getName(),
                    'email' => $res->getCustomer()->getEmail(),
                    'phone' => $res->getCustomer()->getPhone()
                ],
                'room' => [
                    'roomNumber' => $res->getRoom()->getRoomNumber(),
                    'type' => $res->getRoom()->getType(),
                    'isAvailable' => $res->getRoom()->isAvailable()
                ],
                'checkinDate' => $res->getCheckInDate(),
                'checkoutDate' => $res->getCheckOutDate(),
                'paymentMethod' => $res->getPaymentMethod()
            ];
        }

        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function loadFromFile(): void {
        if (!file_exists($this->file)) return;

        $json = file_get_contents($this->file);
        $decoded = json_decode($json, true);

        foreach ($decoded as $item) {
            if (!isset($item['customer']) || !isset($item['room'])) continue;

            $customerData = $item['customer'];
            $roomData = $item['room'];

            $customer = new Customer(
                $customerData['name'],
                $customerData['email'],
                $customerData['phone']
            );

            $room = RoomFactory::create(
                $roomData['type'],
                $roomData['roomNumber'],
                $roomData['isAvailable'] ?? true
            );

            $reservation = new Reservation(
                $customer,
                $room,
                $item['checkinDate'],
                $item['checkoutDate'],
                $item['paymentMethod'] ?? 'Belum dipilih'
            );

            $this->reservations[] = $reservation;
        }
    }

    public function showReservations(): void {
        include(__DIR__ . '/../View/reservation_list.php');
    }
}
