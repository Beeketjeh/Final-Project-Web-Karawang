<?php

// PBO - Namespace: mengelompokkan class statistik.
namespace App\Statistik;

require_once __DIR__ . '/Statistik.php';

// PBO - Inheritance: class turunan mewarisi class Statistik.
class StatistikWisata extends Statistik
{
    // PBO - Polymorphism (method overriding); BASIS DATA - agregasi COUNT.
    public function hitung(): int
    {
        return $this->hitungData(
            "SELECT COUNT(*) FROM wisata"
        );
    }

    // PBO - Polymorphism (method overriding): menyediakan label statistik.
    public function getLabel(): string
    {
        return 'Total wisata';
    }
}