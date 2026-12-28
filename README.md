# Final-Project-Web-Karawang
# Sistem Informasi Wisata Karawang Berbasis Web
# Explore Karawang

Sistem Informasi Wisata Karawang berbasis web menggunakan PHP Native, OOP, dan MySQL.

## Panduan Instalasi

1. Download atau clone repository ini.
2. Letakkan folder project di dalam `www` (Laragon) atau `htdocs` (XAMPP).
3. Aktifkan Apache dan MySQL.
4. Buka phpMyAdmin.
5. Buat database dengan nama `db_explore_karawang`.
6. Import file `database/schema.sql` ke database tersebut.
7. Gunakan MySQL 8 dan PHP 8.3 sesuai lingkungan pengembangan.
8. Buka project melalui localhost.

## Konfigurasi SMTP

Fitur reset password menggunakan PHPMailer melalui SMTP.

Konfigurasi SMTP disimpan secara terpisah dan tidak disertakan dalam repository untuk menjaga keamanan kredensial email.

Pengujian fitur reset password memerlukan konfigurasi SMTP yang aktif.

## Catatan Pengujian Reset Password

Pengujian fitur reset password disarankan melalui website hosting karena konfigurasi base_url mengarah ke alamat hosting.

Pengujian melalui localhost memerlukan penyesuaian base_url pada file config/app.php dan konfigurasi SMTP secara lokal.

