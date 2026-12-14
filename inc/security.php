<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Security
{
    // Memulai session dengan pengamanan
    // PBO - Static Method; PEMROGRAMAN WEB - Session dan konfigurasi cookie.
    public static function mulaiSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {

            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.use_trans_sid', '0');

            $https = !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off';

            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $https,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            session_start();
        }
    }

    // Membuat token CSRF
    // PBO - Static Method; PEMROGRAMAN WEB - Keamanan CSRF: membuat token sesi.
    public static function token(string $key): string
    {
        self::mulaiSession();

        if (empty($_SESSION[$key])) {

            $_SESSION[$key] =
                bin2hex(random_bytes(32));
        }

        return $_SESSION[$key];
    }

    // Memeriksa token CSRF
    // PBO - Static Method; PEMROGRAMAN WEB - Validasi token.
    public static function validasiToken(
        string $key,
        $token
    ): bool
    {
        self::mulaiSession();

        return !empty($_SESSION[$key])
            && is_string($token)
            && hash_equals($_SESSION[$key], $token);
    }

    // Memastikan request menggunakan POST
    // PBO - Static Method; PEMROGRAMAN WEB - Validasi metode HTTP POST.
    public static function wajibPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);

            header('Allow: POST');

            exit('Metode permintaan tidak diizinkan.');
        }
    }

    // Mengamankan output HTML
    // PBO - Static Method; PEMROGRAMAN WEB - Escaping HTML untuk mencegah XSS.
    public static function escape($value): string
    {
        return htmlspecialchars(
            (string)($value ?? ''),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    // Mengambil input teks
    // PBO - Static Method; PEMROGRAMAN WEB - Validasi input teks.
    public static function teks($value): string
    {
        return is_string($value)
            ? trim($value)
            : '';
    }

    // Validasi bilangan bulat
    // PBO - Static Method; PEMROGRAMAN WEB - Validasi input bilangan bulat.
    public static function integer($value)
    {
        if (!is_string($value) && !is_int($value)) {
            return false;
        }

        return filter_var(
            $value,
            FILTER_VALIDATE_INT
        );
    }

    // Header keamanan website
    // PBO - Static Method; PEMROGRAMAN WEB - Header keamanan HTTP.
    public static function headerKeamanan(): void
    {
        if (!headers_sent()) {

            header('X-Content-Type-Options: nosniff');

            header('X-Frame-Options: SAMEORIGIN');

            header(
                'Referrer-Policy: strict-origin-when-cross-origin'
            );
        }
    }
}