<?php
namespace App\Model;

class KamarDeluxe extends Room {
    public function getType(): string { return 'Deluxe'; }
    public function getPrice(): float { return 650000; }
    public function getImage(): string { return 'img/deluxe.jpg'; }
    public function getCapacity(): string { return '3 orang'; }
    public function hitungTarif(int $jumlahMalam): float { return $this->getPrice() * $jumlahMalam; }
}
