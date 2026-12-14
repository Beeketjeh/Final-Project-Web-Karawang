<?php

require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/classes/User.php';

// Memastikan request menggunakan POST
Security::wajibPost();

// Memastikan pengguna sudah login
if (!login()) {

    header('Location: index.php');
    exit;
}

// Memeriksa token CSRF
// PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
if (!Security::validasiToken(
    'csrf_logout',
    $_POST['csrf'] ?? ''
)) {

    http_response_code(403);

    exit('Permintaan logout tidak valid.');
}

// Menghapus session pengguna
User::logout();

// Kembali ke halaman beranda
header('Location: index.php');
exit;