<?php
namespace App\Model;

class KamarSuite extends Room {
    public function getType(): string {
        return 'Suite';
    }

    public function getPrice(): float {
        return 900000;
    }

    public function getImage(): string {
        return 'img/suite.avif';
    }

    public function getCapacity(): string {
        return '4 orang';
    }

    public function hitungTarif(int $jumlahMalam): float {
        return $this->getPrice() * $jumlahMalam;
    }
}
