<?php
namespace App\Controller;

use App\Model\Reservation;
use App\Model\Customer;
use App\Model\RoomFactory;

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
            $this->reservations = array_values($this->reservations); // reindex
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
                    'price' => $res->getRoom()->getPrice(),
                    'isAvailable' => $res->getRoom()->isAvailable(),
                    'image' => $res->getRoom()->getImage(),
                    'capacity' => $res->getRoom()->getCapacity()
                ],
                'checkinDate' => $res->getCheckInDate(),
                'checkoutDate' => $res->getCheckOutDate(),
                'paymentMethod' => $res->getPaymentMethod(),
                'bukti_pembayaran' => $res->getBuktiPembayaran()
            ];
        }

        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function loadFromFile(): void {
        if (!file_exists($this->file)) return;
        
        $json = file_get_contents($this->file);
        $decoded = json_decode($json, true);
        
        foreach ($decoded as $item) {
            $customerData = $item['customer'];
            $roomData     = $item['room'];
            
            $customer = new Customer($customerData['name'],
                                 $customerData['email'],
                                 $customerData['phone']);

        // ←  bebas pakai RoomFactory atau langsung new KamarStandar/Deluxe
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
            $item['paymentMethod'] ?? ''
        );

        // pindahkan ke sini
        if (isset($item['bukti_pembayaran'])) {
            $reservation->setBuktiPembayaran($item['bukti_pembayaran']);
        }

        $this->reservations[] = $reservation;
    }
}


    public function showReservations(): void {
        include(__DIR__ . '/../View/reservation_list.php');
    }
}
