<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Kategori.php';
require '../inc/functions.php';

// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// PBO - Object: membuat instance class.
$kategori = new Kategori($conn);

$err = '';
$id = (int)($_GET['edit'] ?? 0);
$nama = '';

// Token keamanan form
// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_kategori'])) {
    $_SESSION['csrf_kategori'] = bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_kategori'];

// Mengambil data kategori untuk edit
if ($id > 0) {
    $item = $kategori->tampilById($id);

    if (!$item) {
        exit('Kategori tidak ditemukan.');
    }

    $nama = $item['nama_kategori'];
}

// Memproses tambah, edit, dan hapus
// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
    if (!hash_equals($token, $_POST['csrf'] ?? '')) {
        exit('Permintaan tidak valid.');
    }

    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id_kategori'] ?? 0);

    try {

        // DELETE
        if ($aksi === 'hapus') {

            if ($kategori->sedangDigunakan($id)) {

                $err = 'Kategori tidak dapat dihapus karena masih digunakan oleh data wisata.';
            } elseif ($kategori->hapus($id)) {

                header('Location: kategori.php');
                exit;
            } else {

                $err = 'Gagal menghapus kategori.';
            }

            $id = 0;
        } elseif ($aksi === 'simpan') {

            $nama = trim($_POST['nama'] ?? '');

            if ($nama === '' || mb_strlen($nama) > 80) {

                $err = 'Nama kategori tidak valid.';
            } else {

                if ($id > 0) {

                    // UPDATE
                    $hasil = $kategori->edit($id, $nama);
                } else {

                    // CREATE
                    $hasil = $kategori->tambah($nama);
                }

                if ($hasil) {
                    header('Location: kategori.php');
                    exit;
                }

                $err = 'Gagal menyimpan kategori.';
            }
        }
    } catch (mysqli_sql_exception $ex) {

        if ($ex->getCode() === 1062) {

            $err = 'Nama kategori sudah tersedia.';
        } elseif ($ex->getCode() === 1451) {

            $err = 'Kategori masih digunakan oleh data wisata.';
        } else {

            error_log($ex->getMessage());
            $err = 'Terjadi kesalahan pada database.';
        }
    }
}

// READ
$data = $kategori->tampilSemua();

$title = 'Kategori';
$prefix = '../';

require '../inc/header.php';

?>

<section class="wrap section narrow">

    <h1>Kelola Kategori</h1>

    <?php if ($err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endif; ?>

    <form class="filters" method="post">

        <input type="hidden" name="csrf"
            value="<?= e($token) ?>">

        <input type="hidden" name="aksi"
            value="simpan">

        <input type="hidden" name="id_kategori"
            value="<?= $id ?>">

        <input
            name="nama"
            placeholder="Nama kategori"
            maxlength="80"
            required
            value="<?= e($nama) ?>">

        <button class="btn" type="submit">
            <?= $id ? 'Simpan Perubahan' : 'Tambah' ?>
        </button>

        <?php if ($id): ?>

            <a class="btn pale" href="kategori.php">
                Batal
            </a>

        <?php endif; ?>

    </form>

    <?php while ($c = $data->fetch_assoc()): ?>

        <div class="rowline">

            <span><?= e($c['nama_kategori']) ?></span>

            <div style="display:flex; gap:12px; align-items:center;">

                <a href="?edit=<?= (int)$c['id_kategori'] ?>">
                    Edit
                </a>

                <form method="post"
                    onsubmit="return confirm('Hapus kategori ini?')">

                    <input type="hidden" name="csrf"
                        value="<?= e($token) ?>">

                    <input type="hidden" name="aksi"
                        value="hapus">

                    <input type="hidden" name="id_kategori"
                        value="<?= (int)$c['id_kategori'] ?>">

                    <button type="submit"
                        style="background:none; border:0; cursor:pointer; color:inherit;">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    <?php endwhile; ?>

</section>

<?php require '../inc/footer.php'; ?>