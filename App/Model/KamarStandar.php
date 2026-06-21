<?php
namespace App\Model;

class KamarStandar extends Room {
    public function getType(): string { return 'Standar'; }
    public function getPrice(): float { return 400000; }
    public function getImage(): string { return 'img/Standart.jpg'; }
    public function getCapacity(): string { return '2 orang'; }
    public function hitungTarif(int $jumlahMalam): float { return $this->getPrice() * $jumlahMalam; }
}
