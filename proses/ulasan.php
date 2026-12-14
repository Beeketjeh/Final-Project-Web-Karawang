<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Ulasan.php';
require_once __DIR__ . '/../classes/Wisata.php';
require_once __DIR__ . '/../inc/functions.php';

// Hanya pengguna biasa yang dapat memberi ulasan
// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_pengguna('../login.php');

// Wajib menggunakan POST
Security::wajibPost();

// Validasi CSRF
// PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
if (!Security::validasiToken(
    'csrf_ulasan',
    $_POST['csrf'] ?? ''
)) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

// PBO - Object: membuat instance class.
$ulasan = new Ulasan($conn);
$wisata = new Wisata($conn);

// ID pengguna diambil dari session
$uid = (int)$_SESSION['user']['id_user'];

$wid = Security::integer(
    $_POST['id_wisata'] ?? ''
);

$id = Security::integer(
    $_POST['id_ulasan'] ?? 0
);

$aksi = Security::teks(
    $_POST['aksi'] ?? 'tambah'
);

$rating = Security::integer(
    $_POST['rating'] ?? ''
);

$komentar = Security::teks(
    $_POST['komentar'] ?? ''
);

// Validasi wisata
if (
    $wid === false ||
    $wid <= 0 ||
    !$wisata->tampilById($wid)
) {
    header('Location: ../wisata.php');
    exit;
}

$berhasil = false;
$pesan = '';

try {

    switch ($aksi) {

        case 'tambah':

            $berhasil = $ulasan->tambah(
                $uid,
                $wid,
                $rating,
                $komentar
            );

            $pesan = $berhasil
                ? 'Ulasan berhasil ditambahkan.'
                : 'Rating harus 1-5 dan komentar wajib diisi, maksimal 2000 karakter.';

            break;

        case 'edit':

            if ($id === false || $id <= 0) {

                $pesan = 'ID ulasan tidak valid.';

                break;
            }

            $berhasil = $ulasan->edit(
                $id,
                $uid,
                $wid,
                $rating,
                $komentar
            );

            $pesan = $berhasil
                ? 'Ulasan berhasil diperbarui.'
                : 'Ulasan tidak dapat diubah atau input tidak valid.';

            break;

        case 'hapus':

            if ($id === false || $id <= 0) {

                $pesan = 'ID ulasan tidak valid.';

                break;
            }

            $berhasil = $ulasan->hapusMilikUser(
                $id,
                $uid,
                $wid
            );

            $pesan = $berhasil
                ? 'Ulasan berhasil dihapus.'
                : 'Ulasan tidak dapat dihapus.';

            break;

        default:

            $pesan = 'Aksi tidak valid.';
    }

} catch (mysqli_sql_exception $ex) {

    error_log($ex->getMessage());

    $berhasil = false;

    $pesan = 'Terjadi kesalahan saat memproses ulasan.';
}

// Menyimpan notifikasi
$_SESSION['pesan_ulasan'] = $pesan;

$_SESSION['status_ulasan'] =
    $berhasil ? 'ok' : 'error';

// Kembali ke halaman detail
header(
    'Location: ../detail.php?id='
    . $wid
    . '#ulasan'
);

exit;