<?php

require_once __DIR__ . '/security.php';

// Memulai session
Security::mulaiSession();

// Mengaktifkan header keamanan
Security::headerKeamanan();

// Mengamankan output HTML
// PEMROGRAMAN WEB - Escaping output HTML.
function e($v)
{
    return Security::escape($v);
}

// Memeriksa status login
// PEMROGRAMAN WEB - Autentikasi: memeriksa kredensial akun.
function login()
{
    return isset($_SESSION['user'])
        && is_array($_SESSION['user'])
        && isset(
            $_SESSION['user']['id_user'],
            $_SESSION['user']['nama'],
            $_SESSION['user']['role']
        )
        && (int)$_SESSION['user']['id_user'] > 0
        && in_array(
            $_SESSION['user']['role'],
            ['admin', 'pengguna'],
            true
        );
}

// Memeriksa role admin
// PEMROGRAMAN WEB - Otorisasi role admin.
function admin()
{
    return login()
        && $_SESSION['user']['role'] === 'admin';
}

// Memeriksa role pengguna
// PEMROGRAMAN WEB - Otorisasi role pengguna.
function pengguna()
{
    return login()
        && $_SESSION['user']['role'] === 'pengguna';
}

// Halaman yang wajib login
// PEMROGRAMAN WEB - Pembatasan akses berdasarkan sesi.
function wajib_login($tujuan = 'login.php')
{
    if (!login()) {

        header('Location: ' . $tujuan);
        exit;
    }
}

// Halaman khusus admin
// PEMROGRAMAN WEB - Pembatasan akses admin.
function wajib_admin()
{
    if (!login()) {

        header('Location: ../login.php');
        exit;
    }

    if (!admin()) {

        http_response_code(403);

        exit('Akses ditolak. Halaman ini khusus admin.');
    }
}

// Halaman khusus pengguna
// PEMROGRAMAN WEB - Pembatasan akses pengguna.
function wajib_pengguna($tujuan = 'login.php')
{
    // PEMROGRAMAN WEB - Kontrol akses halaman.
    wajib_login($tujuan);

    if (!pengguna()) {

        http_response_code(403);

        exit('Anda tidak memiliki hak akses.');
    }
}