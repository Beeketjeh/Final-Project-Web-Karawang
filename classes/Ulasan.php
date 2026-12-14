<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Ulasan
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Validasi rating dan komentar
    // PEMROGRAMAN WEB - Validasi server-side: memeriksa data masukan.
    private function validasi($rating, $komentar)
    {
        $ratingValid = filter_var(
            $rating,
            FILTER_VALIDATE_INT
        );

        return $ratingValid !== false
            && $ratingValid >= 1
            && $ratingValid <= 5
            && trim($komentar) !== ''
            && mb_strlen($komentar) <= 2000;
    }

    // Menampilkan seluruh ulasan
    // BASIS DATA - Read: mengambil daftar data.
    public function tampilSemua()
    {
        $sql = "SELECT x.*, u.nama, w.nama_wisata
                FROM ulasan x
                JOIN users u
                ON x.id_user = u.id_user
                JOIN wisata w
                ON x.id_wisata = w.id_wisata
                ORDER BY x.id_ulasan DESC";

        return $this->conn->query($sql);
    }

    // Menampilkan ulasan berdasarkan wisata
    // BASIS DATA - Read dan JOIN: mengambil ulasan wisata beserta nama pengguna.
    public function tampilByWisata($wid)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT x.*, u.nama
             FROM ulasan x
             JOIN users u
             ON x.id_user = u.id_user
             WHERE x.id_wisata = ?
             ORDER BY x.id_ulasan DESC"
        );

        $stmt->bind_param("i", $wid);
        $stmt->execute();

        return $stmt->get_result();
    }

    // Memeriksa kepemilikan ulasan
    // BASIS DATA - Read: mengambil ulasan berdasarkan kepemilikan.
    public function tampilMilikUser($id, $uid, $wid)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT * FROM ulasan
             WHERE id_ulasan = ?
             AND id_user = ?
             AND id_wisata = ?"
        );

        $stmt->bind_param(
            "iii", $id, $uid, $wid
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan ulasan
    // BASIS DATA - Create: menambahkan data menggunakan INSERT.
    public function tambah(
        $uid, $wid, $rating, $komentar
    )
    {
        if (
            $uid <= 0 ||
            $wid <= 0 ||
            !$this->validasi($rating, $komentar)
        ) {
            return false;
        }

        $komentar = trim($komentar);

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "INSERT INTO ulasan
             (id_user, id_wisata, rating, komentar)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "iiis",
            $uid,
            $wid,
            $rating,
            $komentar
        );

        return $stmt->execute();
    }

    // Mengedit ulasan milik sendiri
    // BASIS DATA - Update: memperbarui data menggunakan UPDATE.
    public function edit(
        $id, $uid, $wid, $rating, $komentar
    )
    {
        if (
            !$this->validasi($rating, $komentar) ||
            !$this->tampilMilikUser($id, $uid, $wid)
        ) {
            return false;
        }

        $komentar = trim($komentar);

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "UPDATE ulasan
             SET rating = ?, komentar = ?
             WHERE id_ulasan = ?
             AND id_user = ?
             AND id_wisata = ?"
        );

        $stmt->bind_param(
            "isiii",
            $rating,
            $komentar,
            $id,
            $uid,
            $wid
        );

        return $stmt->execute();
    }

    // Menghapus ulasan milik sendiri
    // BASIS DATA - Delete: menghapus ulasan milik pengguna.
    public function hapusMilikUser($id, $uid, $wid)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "DELETE FROM ulasan
             WHERE id_ulasan = ?
             AND id_user = ?
             AND id_wisata = ?"
        );

        $stmt->bind_param(
            "iii", $id, $uid, $wid
        );

        return $stmt->execute()
            && $stmt->affected_rows > 0;
    }

    // Menghapus ulasan oleh admin
    // BASIS DATA - Delete: menghapus ulasan oleh admin.
    public function hapusAdmin($id)
    {
        if ($id <= 0) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "DELETE FROM ulasan
             WHERE id_ulasan = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute()
            && $stmt->affected_rows > 0;
    }

    // Statistik rating wisata
    // BASIS DATA - Agregasi: mengambil statistik ulasan.
    public function statistik($wid)
    {
        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT
                COALESCE(AVG(rating), 0) AS rata_rata,
                COUNT(*) AS jumlah
             FROM ulasan
             WHERE id_wisata = ?"
        );

        $stmt->bind_param("i", $wid);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menghitung seluruh ulasan
    // BASIS DATA - Agregasi COUNT: menghitung jumlah data.
    public function hitungSemua()
    {
        $hasil = $this->conn->query(
            "SELECT COUNT(*) FROM ulasan"
        );

        return (int)$hasil->fetch_row()[0];
    }
}