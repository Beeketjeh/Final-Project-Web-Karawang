<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class LinearSearch
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private int $jumlahPemeriksaan = 0;
    private float $waktuEksekusi = 0;

    // Algoritma Linear Search
    // DAA - Linear Search: memeriksa seluruh data, O(n) terhadap jumlah data (biaya pencocokan dianggap konstan).
    public function cari(
        array $data,
        string $keyword,
        int $kategori = 0
    ): array
    {
        $hasil = [];

        $keyword = trim($keyword);

        $this->jumlahPemeriksaan = 0;

        // Mencatat waktu awal algoritma
        // DAA - Pengukuran waktu awal algoritma.
        $waktuAwal = microtime(true);

        // Memeriksa setiap data secara berurutan
        // DAA - Traversal: memeriksa setiap elemen tanpa berhenti pada kecocokan pertama.
        foreach ($data as $wisata) {

            $this->jumlahPemeriksaan++;

            // Pencocokan kata kunci
            $cocokKeyword =
                $keyword === '' ||

                mb_stripos(
                    $wisata['nama_wisata'],
                    $keyword
                ) !== false ||

                mb_stripos(
                    $wisata['alamat'],
                    $keyword
                ) !== false;

            // Pencocokan kategori
            $cocokKategori =
                $kategori === 0 ||

                (int)$wisata['id_kategori']
                === $kategori;

            // Menyimpan data yang sesuai
            if ($cocokKeyword && $cocokKategori) {

                $hasil[] = $wisata;
            }
        }

        // Menghitung waktu eksekusi dalam milidetik
        // DAA - Menghitung durasi eksekusi dalam milidetik.
        $this->waktuEksekusi =
            (microtime(true) - $waktuAwal) * 1000;

        return $hasil;
    }

    // Getter jumlah pemeriksaan
    // PBO - Getter; DAA - jumlah pemeriksaan pencarian.
    public function getJumlahPemeriksaan(): int
    {
        return $this->jumlahPemeriksaan;
    }

    // Getter waktu eksekusi
    // PBO - Getter; DAA - waktu eksekusi pencarian.
    public function getWaktuEksekusi(): float
    {
        return $this->waktuEksekusi;
    }
}