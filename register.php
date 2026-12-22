<?php

require_once 'config/koneksi.php';
require_once 'classes/User.php';
require 'inc/functions.php';

// PBO - Object: membuat instance class.
$user = new User($conn);

$err = '';
$nama = '';
$email = '';

// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_register'])) {
    $_SESSION['csrf_register'] =
        bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_register'];

// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    // PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
    if (!hash_equals(
        $token,
        $_POST['csrf'] ?? ''
    )) {

        $err = 'Permintaan tidak valid.';
    } elseif (
        $nama === '' ||
        mb_strlen($nama) > 100 ||
        strlen($email) > 120 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($pw) < 6 ||
        strlen($pw) > 72
    ) {

        $err = 'Periksa data. Password harus 6-72 byte.';
    } else {

        try {

            if ($user->emailTerdaftar($email)) {

                $err = 'Email sudah digunakan.';
            } elseif ($user->register(
                $nama,
                $email,
                $pw
            )) {

                unset($_SESSION['csrf_register']);

                header('Location: login.php?registered=1');
                exit;
            } else {

                $err = 'Registrasi gagal.';
            }
        } catch (mysqli_sql_exception $ex) {

            if ($ex->getCode() === 1062) {

                $err = 'Email sudah digunakan.';
            } else {

                error_log($ex->getMessage());
                $err = 'Registrasi gagal.';
            }
        }
    }
}

$title = 'Daftar';
$prefix = '';

require 'inc/header.php';

?>

<section class="auth">

    <form class="form" method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e($token) ?>">

        <p class="eyebrow">BUAT AKUN</p>

        <h1>Daftar Explore Karawang</h1>

        <?php if ($err): ?>

            <p class="error">
                <?= e($err) ?>
            </p>

        <?php endif; ?>

        <label>Nama lengkap</label>

        <input
            name="nama"
            maxlength="100"
            value="<?= e($nama) ?>"
            required>

        <label>Email</label>

        <input
            type="email"
            name="email"
            maxlength="120"
            value="<?= e($email) ?>"
            required>

        <label>Password (minimal 6 karakter)</label>

        <input
            type="password"
            name="password"
            minlength="6"
            maxlength="72"
            autocomplete="new-password"
            required>

        <button class="btn" type="submit">
            Daftar
        </button>

        <p>
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>

    </form>

</section>

<?php require 'inc/footer.php'; ?>