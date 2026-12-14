<?php

require_once 'config/koneksi.php';
require_once 'classes/User.php';
require 'inc/functions.php';

// PBO - Object: membuat instance class.
$user = new User($conn);

$err = '';
$email = '';

// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] =
        bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_login'];

// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    // PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
    if (!hash_equals(
        $token,
        $_POST['csrf'] ?? ''
    )) {

        $err = 'Permintaan tidak valid.';
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $pw === ''
    ) {

        $err = 'Email atau password tidak valid.';
    } else {

        $u = $user->login($email, $pw);

        if ($u) {

            $user->buatSession($u);

            unset($_SESSION['csrf_login']);

            if ($u['role'] === 'admin') {

                header('Location: admin/index.php');
            } else {

                header('Location: index.php');
            }

            exit;
        } else {

            $err = 'Email atau password salah.';
        }
    }
}

$title = 'Masuk';
$prefix = '';

require 'inc/header.php';

?>

<section class="auth">

    <form class="form" method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e($token) ?>">

        <p class="eyebrow">
            SELAMAT DATANG
        </p>

        <h1>Masuk akun</h1>

        <?php if (!empty($_SESSION['reset_success'])): ?>

            <div class="reset-success">

                <strong>✓ Password berhasil diperbarui.</strong>

                <p>
                    Silakan masuk menggunakan password baru Anda.
                </p>

            </div>

            <?php unset($_SESSION['reset_success']); ?>

        <?php endif; ?>

        <?php if ($err): ?>

            <p class="error">
                <?= e($err) ?>
            </p>

        <?php endif; ?>


        <?php if (($_GET['reset'] ?? '') === 'success'): ?>

            <div class="reset-success" role="status">

                <strong>Password berhasil diperbaharui.</strong>

                <p class="ok">

                    Silakan masuk menggunakan password baru.
                </p>

            </div>


        <?php endif; ?>
        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= e($email) ?>"
            autocomplete="email"
            required>

        <label>Password</label>

        <input
            type="password"
            name="password"
            autocomplete="current-password"
            required>

        <button class="btn" type="submit">
            Masuk
        </button>
        <p style="text-align: right;">
            <a href="forgot_password.php">
                Lupa Password?
            </a>
        </p>
        <p>
            Belum punya akun?
            <a href="register.php">Daftar</a>
        </p>

    </form>

</section>

<?php require 'inc/footer.php'; ?>