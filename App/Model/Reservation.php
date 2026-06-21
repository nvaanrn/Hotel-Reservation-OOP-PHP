<?php
namespace App\Model;

use App\Model\Customer;
use App\Model\Room;

class Reservation {
    private Customer $customer;
    private Room $room;
    private string $checkIn;
    private string $checkOut;
    private string $paymentMethod;
    private ?string $buktiPembayaran = null;


    public function __construct(Customer $customer, Room $room, string $checkIn, string $checkOut, string $paymentMethod = '') {
        $this->customer = $customer;
        $this->room = $room;
        $this->checkIn = $checkIn;
        $this->checkOut = $checkOut;
        $this->paymentMethod = $paymentMethod;
    }

    public function getCustomer(): Customer {
        return $this->customer;
    }

    public function getRoom(): Room {
        return $this->room;
    }

    public function getCheckInDate(): string {
        return $this->checkIn;
    }

    public function getCheckOutDate(): string {
        return $this->checkOut;
    }

    public function getPaymentMethod(): string {
        return $this->paymentMethod;
    }

    public function setBuktiPembayaran(string $filename): void {
        $this->buktiPembayaran = $filename;
    }

    public function getBuktiPembayaran(): ?string {
        return $this->buktiPembayaran;
    }

    public function toArray(): array {
        return [
            'customer_name' => $this->customer->getName(),
            'email' => $this->customer->getEmail(),
            'phone' => $this->customer->getPhone(),
            'room_number' => $this->room->getRoomNumber(),
            'room_type' => $this->room->getType(),
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'payment_method' => $this->paymentMethod,
        ];
    }

    public static function fromArray(array $data): self {
        $customer = new Customer($data['customer_name'], $data['email'], $data['phone']);
        $room = new Room($data['room_number'], $data['room_type'], 0); 
        return new self($customer, $room, $data['check_in'], $data['check_out'], $data['payment_method'] ?? '');
    }
}
