<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Wisata.php';
require_once __DIR__ . '/../inc/functions.php';

// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// PBO - Object: membuat instance class.
$wisata = new Wisata($conn);

// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_hapus_wisata'])) {

    $_SESSION['csrf_hapus_wisata'] =
        bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_hapus_wisata'];

// Proses hapus wisata
// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrf = $_POST['csrf'] ?? '';

    if (!is_string($csrf) ||
        !hash_equals($token, $csrf)) {

        http_response_code(403);
        exit('Permintaan tidak valid.');
    }

    $id = (int)($_POST['id_wisata'] ?? 0);

    if ($id > 0) {

        try {

            if ($wisata->hapus($id)) {

                $_SESSION['pesan_wisata'] =
                    'Data wisata berhasil dihapus.';

            } else {

                $_SESSION['pesan_wisata'] =
                    'Data wisata gagal dihapus.';
            }

        } catch (mysqli_sql_exception $ex) {

            error_log($ex->getMessage());

            $_SESSION['pesan_wisata'] =
                'Terjadi kesalahan saat menghapus wisata.';
        }
    }

    header('Location: wisata.php');
    exit;
}

$pesan = $_SESSION['pesan_wisata'] ?? '';

unset($_SESSION['pesan_wisata']);

$data = $wisata->tampilSemua();

$title = 'Kelola Wisata';
$prefix = '../';

require __DIR__ . '/../inc/header.php';

?>

<section class="wrap section">

    <div class="heading">

        <h1>Kelola Wisata</h1>

        <a class="btn" href="form_wisata.php">
            + Tambah Wisata
        </a>

    </div>

    <?php if ($pesan): ?>

        <p><?= e($pesan) ?></p>

    <?php endif; ?>

    <div class="table">

        <table>

            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php while ($w = $data->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?= e($w['nama_wisata']) ?>
                    </td>

                    <td>
                        <?= e($w['nama_kategori']) ?>
                    </td>

                    <td>

                        <a href="form_wisata.php?id=<?= (int)$w['id_wisata'] ?>">
                            Edit
                        </a>

                        ·

                        <form
                            method="post"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus wisata ini?')">

                            <input type="hidden"
                                   name="csrf"
                                   value="<?= e($token) ?>">

                            <input type="hidden"
                                   name="id_wisata"
                                   value="<?= (int)$w['id_wisata'] ?>">

                            <button
                                type="submit"
                                style="background:none;
                                       border:none;
                                       color:#dc3545;
                                       cursor:pointer;">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

            <?php endwhile; ?>

            <?php if ($data->num_rows === 0): ?>

                <tr>
                    <td colspan="3">
                        Belum ada data wisata.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>