<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Kategori
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Validasi nama kategori
    // PEMROGRAMAN WEB - Validasi server-side: memeriksa data masukan.
    private function validasi($nama): bool
    {
        return trim($nama) !== ''
            && mb_strlen($nama) <= 100;
    }

    // Menampilkan seluruh kategori
    // BASIS DATA - Read: mengambil daftar data.
    public function tampilSemua()
    {
        return $this->conn->query(
            "SELECT * FROM kategori
             ORDER BY nama_kategori ASC"
        );
    }

    // Menampilkan kategori berdasarkan ID
    // BASIS DATA - Read: mengambil data berdasarkan ID.
    public function tampilById($id)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT * FROM kategori
             WHERE id_kategori = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan kategori
    // BASIS DATA - Create: menambahkan data menggunakan INSERT.
    public function tambah($nama)
    {
        $nama = trim($nama);

        if (!$this->validasi($nama)) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "INSERT INTO kategori (nama_kategori)
             VALUES (?)"
        );

        $stmt->bind_param("s", $nama);

        return $stmt->execute();
    }

    // Mengubah kategori
    // BASIS DATA - Update: memperbarui data menggunakan UPDATE.
    public function edit($id, $nama)
    {
        $nama = trim($nama);

        if (
            $id <= 0 ||
            !$this->validasi($nama) ||
            !$this->tampilById($id)
        ) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "UPDATE kategori
             SET nama_kategori = ?
             WHERE id_kategori = ?"
        );

        $stmt->bind_param("si", $nama, $id);

        return $stmt->execute();
    }

    // Memeriksa kategori yang sedang digunakan
    // BASIS DATA - Read dan COUNT: memeriksa penggunaan kategori.
    public function sedangDigunakan($id)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM wisata
             WHERE id_kategori = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_row();

        return (int)$hasil[0] > 0;
    }

    // Menghapus kategori
    // BASIS DATA - Delete: menghapus data menggunakan DELETE.
    public function hapus($id)
    {
        if (
            $id <= 0 ||
            $this->sedangDigunakan($id)
        ) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "DELETE FROM kategori
             WHERE id_kategori = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute()
            && $stmt->affected_rows > 0;
    }
}