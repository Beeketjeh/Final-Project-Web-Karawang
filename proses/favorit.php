<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Favorit.php';
require_once __DIR__ . '/../classes/Wisata.php';
require_once __DIR__ . '/../inc/functions.php';

// Hak akses pengguna
// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_pengguna('../login.php');

// Validasi metode request
Security::wajibPost();

// Validasi token
// PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
if (!Security::validasiToken(
    'csrf_favorit',
    $_POST['csrf'] ?? ''
)) {
    http_response_code(403);
    exit('Permintaan tidak valid.');
}

// PBO - Object: membuat instance class.
$favorit = new Favorit($conn);
$wisata = new Wisata($conn);

$uid = (int)$_SESSION['user']['id_user'];

$wid = Security::integer(
    $_POST['id_wisata'] ?? ''
);

// Validasi ID wisata
if (
    $wid === false ||
    $wid <= 0 ||
    !$wisata->tampilById($wid)
) {
    header('Location: ../wisata.php');
    exit;
}

try {

    if ($favorit->tambah($uid, $wid)) {

        $_SESSION['pesan_favorit'] =
            'Wisata berhasil disimpan ke favorit.';

        $_SESSION['status_favorit'] = 'ok';

    } else {

        $_SESSION['pesan_favorit'] =
            'Gagal menyimpan wisata favorit.';

        $_SESSION['status_favorit'] = 'error';
    }

} catch (mysqli_sql_exception $ex) {

    error_log($ex->getMessage());

    $_SESSION['pesan_favorit'] =
        'Terjadi kesalahan saat menyimpan favorit.';

    $_SESSION['status_favorit'] = 'error';
}

header('Location: ../detail.php?id=' . $wid);

exit;