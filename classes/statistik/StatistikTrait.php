<?php

// PBO - Namespace: mengelompokkan class statistik.
namespace App\Statistik;

// PBO - Trait: penggunaan ulang method statistik.
trait StatistikTrait
{
    // PBO - Trait: method bersama untuk menghitung hasil query.
    protected function hitungData(string $sql): int
    {
        $hasil = $this->conn->query($sql);

        $data = $hasil->fetch_row();

        return (int)$data[0];
    }
}