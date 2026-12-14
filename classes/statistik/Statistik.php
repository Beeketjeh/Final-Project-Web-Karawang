<?php

// PBO - Namespace: mengelompokkan class statistik.
namespace App\Statistik;

require_once __DIR__ . '/StatistikInterface.php';
require_once __DIR__ . '/StatistikTrait.php';

// PBO - Abstract Class dan Interface: dasar pewarisan statistik.
abstract class Statistik implements StatistikInterface
{
    // PBO - Trait: menyertakan method bersama.
    use StatistikTrait;

    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    protected $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct(\mysqli $conn)
    {
        $this->conn = $conn;
    }

    // PBO - Abstract Method: wajib diimplementasikan class turunan.
    abstract public function hitung(): int;

    // PBO - Abstract Method: wajib diimplementasikan class turunan.
    abstract public function getLabel(): string;
}