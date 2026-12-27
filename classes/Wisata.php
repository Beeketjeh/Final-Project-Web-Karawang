<?php

require_once __DIR__ . '/LinearSearch.php';

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Wisata
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $conn;
    private LinearSearch $linearSearch;

    // Constructor
    // PBO - Constructor: inisialisasi objek.
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;

        $this->linearSearch = new LinearSearch();
    }

    // Validasi data wisata
    // PEMROGRAMAN WEB - Validasi server-side: memeriksa data masukan.
    private function validasi(
    $kid, $nama, $alamat, $jam, $foto, $desk, $linkMaps
    ): bool
    {
        if (
            $kid <= 0 ||
            trim($nama) === '' ||
            trim($alamat) === '' ||
            trim($desk) === '' ||
            mb_strlen($nama) > 150 ||
            mb_strlen($jam) > 100 ||
            mb_strlen($foto) > 255 ||
            strlen($alamat) > 65535 ||
            strlen($desk) > 65535
        ) {
            return false;
        }
        // Validasi link Google Maps
        if ($linkMaps !== '' && (
            strlen($linkMaps) > 65535 ||
            !filter_var($linkMaps, FILTER_VALIDATE_URL) ||
            !in_array(parse_url($linkMaps, PHP_URL_SCHEME), ['http', 'https'], true)
        )) {
        return false;
        }
        // Validasi alamat foto
        if ($foto !== '') {

            $urlValid =
                filter_var($foto, FILTER_VALIDATE_URL)
                && in_array(
                    strtolower(
                        parse_url($foto, PHP_URL_SCHEME)
                    ),
                    ['http', 'https'],
                    true
                );

            $fileValid =
                preg_match(
                    '~^assets/img/[a-zA-Z0-9_./ -]+\.(jpg|jpeg|png|webp|gif|svg)$~iD',
                    $foto
                )
                && !str_contains($foto, '..');

            if (!$urlValid && !$fileValid) {
                return false;
            }
        }

        return true;
    }

    // Menampilkan seluruh wisata
    // BASIS DATA - Read: mengambil daftar data.
    public function tampilSemua()
    {
        $sql = "SELECT w.*, k.nama_kategori
                FROM wisata w
                LEFT JOIN kategori k
                ON w.id_kategori = k.id_kategori
                ORDER BY w.id_wisata DESC";

        return $this->conn->query($sql);
    }

    // Menampilkan wisata berdasarkan ID
    // BASIS DATA - Read: mengambil data berdasarkan ID.
    public function tampilById($id)
    {
        $sql = "SELECT w.*, k.nama_kategori
                FROM wisata w
                LEFT JOIN kategori k
                ON w.id_kategori = k.id_kategori
                WHERE w.id_wisata = ?";

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

        // Menambahkan wisata
        // BASIS DATA - Create: menambahkan data menggunakan INSERT.
        public function tambah(
            $kid, $nama, $alamat, $jam, $foto, $desk, $linkMaps
        )
    {
        if (!$this->validasi(
            $kid, $nama, $alamat, $jam, $foto, $desk, $linkMaps
    )) {
        return false;
    }

    $sql = "INSERT INTO wisata
            (
                id_kategori,
                nama_wisata,
                alamat,
                jam_operasional,
                foto,
                deskripsi,
                link_maps
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // BASIS DATA - Prepared Statement
    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "issssss",
        $kid,
        $nama,
        $alamat,
        $jam,
        $foto,
        $desk,
        $linkMaps
    );

    return $stmt->execute();
}

    // Mengedit wisata
    // BASIS DATA - Update: memperbarui data menggunakan UPDATE.
    public function edit(
        $id, $kid, $nama, $alamat, $jam, $foto, $desk, $linkMaps
    )
    {
        if (
            $id <= 0 ||
            !$this->tampilById($id) ||
            !$this->validasi(
                $kid, $nama, $alamat, $jam, $foto, $desk, $linkMaps
            )
        ) {
            return false;
        }

        $sql = "UPDATE wisata SET
                    id_kategori = ?,
                    nama_wisata = ?,
                    alamat = ?,
                    jam_operasional = ?,
                    foto = ?,
                    deskripsi = ?,
                    link_maps = ?
                WHERE id_wisata = ?";

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "issssssi",
            $kid,
            $nama,
            $alamat,
            $jam,
            $foto,
            $desk,
            $linkMaps,      
            $id
        );

        return $stmt->execute();
    }

    // Menghapus wisata
    // BASIS DATA - Delete: menghapus data menggunakan DELETE.
    public function hapus($id)
    {
        if ($id <= 0) {
            return false;
        }

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "DELETE FROM wisata
            WHERE id_wisata = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute()
            && $stmt->affected_rows > 0;
    }

    // Pencarian menggunakan Linear Search
    // BASIS DATA dan DAA - Read dan JOIN, lalu delegasi pencarian ke Linear Search.
    public function cari($cari, $kid): array
    {
        // Mengambil seluruh data dari MySQL
        $sql = "SELECT w.*, k.nama_kategori
                FROM wisata w
                LEFT JOIN kategori k
                ON w.id_kategori = k.id_kategori
                ORDER BY w.nama_wisata ASC";

        $result = $this->conn->query($sql);

        // Mengubah hasil query menjadi array
        $data = $result->fetch_all(MYSQLI_ASSOC);

        // Menjalankan algoritma Linear Search
        return $this->linearSearch->cari(
            $data,
            (string)$cari,
            (int)$kid
        );
    }

    // Mengambil jumlah pemeriksaan algoritma
    // PBO - Getter; DAA - jumlah pemeriksaan pencarian.
    public function getJumlahPemeriksaan(): int
    {
        return $this->linearSearch
            ->getJumlahPemeriksaan();
    }

    // Mengambil waktu eksekusi algoritma
    // PBO - Getter; DAA - waktu eksekusi pencarian.
    public function getWaktuEksekusi(): float
    {
        return $this->linearSearch
            ->getWaktuEksekusi();
    }

    // Rekomendasi wisata
    // BASIS DATA - JOIN, ORDER BY dan LIMIT: rekomendasi berdasarkan rating dan jumlah ulasan.
    public function rekomendasi()
    {
        $sql = "SELECT w.*, k.nama_kategori
                FROM wisata w
                LEFT JOIN kategori k
                ON w.id_kategori = k.id_kategori
                ORDER BY
                    COALESCE(w.rating, 0) DESC,
                    COALESCE(w.jumlah_ulasan, 0) DESC,
                    w.id_wisata DESC
                LIMIT 6";

        return $this->conn->query($sql);
    }

    // Menghitung seluruh wisata
    // BASIS DATA - Agregasi COUNT: menghitung jumlah data.
    public function hitungSemua()
    {
        $hasil = $this->conn->query(
            "SELECT COUNT(*) FROM wisata"
        );

        return (int)$hasil->fetch_row()[0];
    }
}