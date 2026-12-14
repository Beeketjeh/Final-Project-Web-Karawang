<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Wisata.php';
require_once __DIR__ . '/../classes/Kategori.php';
require_once __DIR__ . '/../inc/functions.php';

// Hak akses khusus admin
// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// Membuat objek
// PBO - Object: membuat instance class.
$wisata = new Wisata($conn);
$kategori = new Kategori($conn);

// Token CSRF
$token = Security::token('csrf_form_wisata');

// Mengambil ID wisata
$id = Security::integer($_GET['id'] ?? 0);

if ($id === false || $id < 0) {
    exit('ID wisata tidak valid.');
}

// Data awal form
$item = [
    'nama_wisata' => '',
    'id_kategori' => 0,
    'alamat' => '',
    'jam_operasional' => '',
    'foto' => '',
    'deskripsi' => ''
];

// Mengambil data jika mode edit
if ($id > 0) {

    $item = $wisata->tampilById($id);

    if (!$item) {
        exit('Data wisata tidak ditemukan.');
    }
}

$err = '';

// Proses penyimpanan
// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi token CSRF
    // PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
    if (!Security::validasiToken(
        'csrf_form_wisata',
        $_POST['csrf'] ?? ''
    )) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }

    // Mengambil data dari form
    $nama = Security::teks(
        $_POST['nama_wisata'] ?? ''
    );

    $kid = Security::integer(
        $_POST['id_kategori'] ?? ''
    );

    $alamat = Security::teks(
        $_POST['alamat'] ?? ''
    );

    $jam = Security::teks(
        $_POST['jam_operasional'] ?? ''
    );

    $foto = Security::teks(
        $_POST['foto'] ?? ''
    );

    $desk = Security::teks(
        $_POST['deskripsi'] ?? ''
    );

    // Mempertahankan input jika terjadi error
    $item = [
        'nama_wisata' => $nama,
        'id_kategori' => $kid,
        'alamat' => $alamat,
        'jam_operasional' => $jam,
        'foto' => $foto,
        'deskripsi' => $desk
    ];

    // Validasi data
    if ($nama === '') {

        $err = 'Nama wisata wajib diisi.';

    } elseif (mb_strlen($nama) > 150) {

        $err = 'Nama wisata maksimal 150 karakter.';

    } elseif ($kid === false || $kid <= 0) {

        $err = 'Kategori wajib dipilih.';

    } elseif (!$kategori->tampilById($kid)) {

        $err = 'Kategori tidak ditemukan.';

    } elseif ($alamat === '') {

        $err = 'Alamat wisata wajib diisi.';

    } elseif (mb_strlen($jam) > 100) {

        $err = 'Jam operasional maksimal 100 karakter.';

    } elseif (mb_strlen($foto) > 255) {

        $err = 'Alamat foto maksimal 255 karakter.';

    } elseif ($desk === '') {

        $err = 'Deskripsi wisata wajib diisi.';

    } else {

        try {

            if ($id > 0) {

                // Proses update wisata
                $berhasil = $wisata->edit(
                    $id,
                    $kid,
                    $nama,
                    $alamat,
                    $jam,
                    $foto,
                    $desk
                );

            } else {

                // Proses tambah wisata
                $berhasil = $wisata->tambah(
                    $kid,
                    $nama,
                    $alamat,
                    $jam,
                    $foto,
                    $desk
                );
            }

            if ($berhasil) {

                $_SESSION['sukses_wisata'] =
                    $id > 0
                    ? 'Data wisata berhasil diperbarui.'
                    : 'Data wisata berhasil ditambahkan.';

                header('Location: wisata.php');
                exit;

            } else {

                $err = 'Data wisata gagal disimpan.';
            }

        } catch (mysqli_sql_exception $ex) {

            error_log($ex->getMessage());

            $err = 'Terjadi kesalahan saat menyimpan data.';
        }
    }
}

// Mengambil daftar kategori
$cats = $kategori->tampilSemua();

// Judul halaman
$title = $id > 0
    ? 'Edit Wisata'
    : 'Tambah Wisata';

$prefix = '../';

require __DIR__ . '/../inc/header.php';

?>

<section class="wrap section narrow">

    <p class="eyebrow">PANEL ADMIN</p>

    <h1><?= e($title) ?></h1>

    <?php if ($err): ?>

        <p class="error">
            <?= e($err) ?>
        </p>

    <?php endif; ?>

    <form class="form" method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e($token) ?>">

        <label>Nama wisata</label>

        <input
            type="text"
            name="nama_wisata"
            value="<?= e($item['nama_wisata']) ?>"
            maxlength="150"
            required>

        <label>Kategori</label>

        <select name="id_kategori" required>

            <option value="">
                Pilih kategori
            </option>

            <?php while ($k = $cats->fetch_assoc()): ?>

                <option
                    value="<?= (int)$k['id_kategori'] ?>"
                    <?= (int)$item['id_kategori']
                        === (int)$k['id_kategori']
                        ? 'selected' : '' ?>>

                    <?= e($k['nama_kategori']) ?>

                </option>

            <?php endwhile; ?>

        </select>

        <label>Alamat</label>

        <textarea
            name="alamat"
            rows="3"
            required><?= e($item['alamat']) ?></textarea>

        <label>Jam operasional</label>

        <input
            type="text"
            name="jam_operasional"
            value="<?= e($item['jam_operasional']) ?>"
            placeholder="Contoh: 08.00 - 17.00"
            maxlength="100">

        <label>Foto wisata</label>

        <input
            type="text"
            name="foto"
            value="<?= e($item['foto']) ?>"
            placeholder="URL foto atau assets/img/foto.jpg"
            maxlength="255">

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            rows="6"
            required><?= e($item['deskripsi']) ?></textarea>

        <button class="btn" type="submit">
            Simpan
        </button>

        <a href="wisata.php">
            Batal
        </a>

    </form>

</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>