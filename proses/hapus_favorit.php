<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Favorit.php';
require_once __DIR__ . '/../inc/functions.php';

// Hak akses pengguna
// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_pengguna('../login.php');

// Wajib menggunakan POST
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

$uid = (int)$_SESSION['user']['id_user'];

$wid = Security::integer(
    $_POST['id_wisata'] ?? ''
);

$asal = Security::teks(
    $_POST['asal'] ?? 'favorit'
);

if ($wid === false || $wid <= 0) {

    header('Location: ../favorit.php');

    exit;
}

try {

    if ($favorit->hapus($uid, $wid)) {

        $_SESSION['pesan_favorit'] =
            'Wisata berhasil dihapus dari favorit.';

        $_SESSION['status_favorit'] = 'ok';

    } else {

        $_SESSION['pesan_favorit'] =
            'Data favorit tidak ditemukan.';

        $_SESSION['status_favorit'] = 'error';
    }

} catch (mysqli_sql_exception $ex) {

    error_log($ex->getMessage());

    $_SESSION['pesan_favorit'] =
        'Terjadi kesalahan saat menghapus favorit.';

    $_SESSION['status_favorit'] = 'error';
}

// Menentukan halaman tujuan
if ($asal === 'detail') {

    header('Location: ../detail.php?id=' . $wid);

} else {

    header('Location: ../favorit.php');
}

exit;