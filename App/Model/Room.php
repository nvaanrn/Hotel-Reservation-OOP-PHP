<?php
namespace App\Model;

abstract class Room {
    protected int $roomNumber;
    protected bool $isAvailable = true;

    public function __construct(int $roomNumber, bool $isAvailable = true) {
        $this->roomNumber = $roomNumber;
        $this->isAvailable = $isAvailable;
    }

    // Getter
    public function getRoomNumber(): int {
        return $this->roomNumber;
    }

    public function isAvailable(): bool {
        return $this->isAvailable;
    }

    // Setter
    public function reserve(): void {
        $this->isAvailable = false;
    }

    public function release(): void {
        $this->isAvailable = true;
    }

    // Abstract methods
    abstract public function getType(): string;
    abstract public function getPrice(): float;
    abstract public function getImage(): string;
    abstract public function getCapacity(): string;

    public function __toString(): string {
        return "Room {$this->roomNumber} - {$this->getType()} - Rp{$this->getPrice()} - " .
               ($this->isAvailable ? "Available" : "Booked");
    }
}
