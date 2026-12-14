<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Ulasan.php';
require '../inc/functions.php';

// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// PBO - Object: membuat instance class.
$ulasan = new Ulasan($conn);

$err = '';

// Token keamanan admin
// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_admin_ulasan'])) {

    $_SESSION['csrf_admin_ulasan'] =
        bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_admin_ulasan'];

// Proses hapus ulasan
// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrf = $_POST['csrf'] ?? '';

    if (
        !is_string($csrf) ||
        !hash_equals($token, $csrf)
    ) {

        exit('Permintaan tidak valid.');
    }

    $id = (int)($_POST['id_ulasan'] ?? 0);

    if ($id > 0) {

        try {

            if ($ulasan->hapusAdmin($id)) {

                header('Location: ulasan.php?hapus=1');
                exit;
            } else {

                $err = 'Ulasan tidak ditemukan.';
            }
        } catch (mysqli_sql_exception $ex) {

            error_log($ex->getMessage());
            $err = 'Gagal menghapus ulasan.';
        }
    }
}

// Mengambil seluruh data ulasan
$data = $ulasan->tampilSemua();

$title = 'Ulasan';
$prefix = '../';

require '../inc/header.php';

?>

<section class="wrap section">

    <h1>Kelola Ulasan</h1>

    <?php if ($err): ?>

        <p class="error"><?= e($err) ?></p>

    <?php endif; ?>

    <?php if (isset($_GET['hapus'])): ?>

        <p class="ok">
            Ulasan berhasil dihapus.
        </p>

    <?php endif; ?>

    <div class="table">

        <table>

            <tr>
                <th>No</th>
                <th>Pengguna</th>
                <th>Wisata</th>
                <th>Rating</th>
                <th>Komentar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($x = $data->fetch_assoc()): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= e($x['nama']) ?></td>

                    <td><?= e($x['nama_wisata']) ?></td>

                    <td>★ <?= (int)$x['rating'] ?>/5</td>

                    <td><?= e($x['komentar']) ?></td>

                    <td><?= e($x['created_at']) ?></td>

                    <td>

                        <form method="post"
                            onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">

                            <input type="hidden"
                                name="csrf"
                                value="<?= e($token) ?>">

                            <input type="hidden"
                                name="id_ulasan"
                                value="<?= (int)$x['id_ulasan'] ?>">

                            <button type="submit"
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
                    <td colspan="7">
                        Belum ada data ulasan.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</section>

<?php require '../inc/footer.php'; ?>