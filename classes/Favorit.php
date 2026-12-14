<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Favorit
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Menampilkan favorit milik pengguna
    // BASIS DATA - Read dan JOIN: mengambil favorit pengguna beserta data wisata.
    public function tampilByUser($uid)
    {
        $sql = "SELECT w.*, k.nama_kategori
                FROM favorit f
                JOIN wisata w
                ON f.id_wisata = w.id_wisata
                LEFT JOIN kategori k
                ON w.id_kategori = k.id_kategori
                WHERE f.id_user = ?
                ORDER BY f.id_wisata DESC";

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $uid);
        $stmt->execute();

        return $stmt->get_result();
    }

    // Memeriksa apakah wisata sudah difavoritkan
    // BASIS DATA - Read: memeriksa keberadaan favorit.
    public function sudahFavorit($uid, $wid)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT id_wisata
             FROM favorit
             WHERE id_user = ?
             AND id_wisata = ?"
        );

        $stmt->bind_param("ii", $uid, $wid);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // Menambahkan favorit
    // BASIS DATA - Create: menambahkan data menggunakan INSERT.
    public function tambah($uid, $wid)
    {
        if ($uid <= 0 || $wid <= 0) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "INSERT INTO favorit
             (id_user, id_wisata)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE
             id_wisata = favorit.id_wisata"
        );

        $stmt->bind_param("ii", $uid, $wid);

        return $stmt->execute();
    }

    // Menghapus favorit milik pengguna
    // BASIS DATA - Delete: menghapus data menggunakan DELETE.
    public function hapus($uid, $wid)
    {
        if ($uid <= 0 || $wid <= 0) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "DELETE FROM favorit
             WHERE id_user = ?
             AND id_wisata = ?"
        );

        $stmt->bind_param("ii", $uid, $wid);

        return $stmt->execute()
            && $stmt->affected_rows > 0;
    }

    // Menghitung jumlah favorit
    // BASIS DATA - Agregasi COUNT: menghitung favorit pengguna.
    public function hitungByUser($uid)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*)
             FROM favorit
             WHERE id_user = ?"
        );

        $stmt->bind_param("i", $uid);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_row();

        return (int)$hasil[0];
    }
}