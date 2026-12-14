<?php

// PBO - Namespace: mengelompokkan class statistik.
namespace App\Statistik;

require_once __DIR__ . '/StatistikInterface.php';

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Dashboard
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private array $daftarStatistik = [];

    // PBO - Interface sebagai tipe parameter: menerima objek statistik.
    public function tambahStatistik(
        StatistikInterface $statistik
    ): void
    {
        $this->daftarStatistik[] = $statistik;
    }

    // PBO - Polymorphism: memanggil method melalui kontrak interface.
    public function tampilkan(): array
    {
        $hasil = [];

        foreach ($this->daftarStatistik as $statistik) {

            $hasil[] = [
                'label' => $statistik->getLabel(),
                'jumlah' => $statistik->hitung()
            ];

        }

        return $hasil;
    }
}