<?php

require_once 'config/koneksi.php';
require_once 'classes/User.php';
require_once 'classes/PasswordReset.php';
require_once 'classes/Mailer.php';
require 'inc/functions.php';

$app = require 'config/app.php';

// PBO - Object: membuat instance class.
$user = new User($conn);
$reset = new PasswordReset($conn);

$err = '';
$ok = '';
$email = '';

// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_forgot'])) {
    $_SESSION['csrf_forgot'] =
        bin2hex(random_bytes(32));
}

$csrf = $_SESSION['csrf_forgot'];

// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');

    // PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
    if (!hash_equals(
        $csrf,
        $_POST['csrf'] ?? ''
    )) {

        $err = 'Permintaan tidak valid.';
    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $err = 'Email tidak valid.';
    } elseif (
        time() - ($_SESSION['last_reset_request'] ?? 0) < 60
    ) {

        $err = 'Silakan tunggu 60 detik sebelum mencoba kembali.';
    } else {

        $_SESSION['last_reset_request'] = time();

        try {

            $u = $user->cariEmail($email);

            if ($u) {

                $token = $reset->buatToken(
                    (int)$u['id_user']
                );

                $link = rtrim($app['base_url'], '/') .
                    '/reset_password.php?token=' .
                    urlencode($token);

                $nama = e($u['nama']);
                $linkAman = e($link);

                $subject = 'Reset Password Explore Karawang';

                $pesan = "
                    <h2>Explore Karawang</h2>

                    <p>Halo, $nama.</p>

                    <p>Kami menerima permintaan
                    untuk mengatur ulang password akun Anda.</p>

                    <p>
                        <a href='$linkAman'>
                            Reset Password
                        </a>
                    </p>

                    <p>Link berlaku selama 30 menit.</p>

                    <p>Jika Anda tidak meminta reset password,
                    abaikan email ini.</p>
                ";

                // PBO - Object: membuat instance class.
                $mailer = new Mailer();

                if (!$mailer->kirim(
                    $u['email'],
                    $u['nama'],
                    $subject,
                    $pesan
                )) {
                    error_log('Pengiriman email reset gagal.');
                }
            }
        } catch (Throwable $e) {

            error_log(
                'Password reset error: ' . $e->getMessage()
            );
        }

        $ok = 'Jika email terdaftar, link reset password akan dikirim ke email Anda.';

        $email = '';
    }
}

$title = 'Lupa Password';
$prefix = '';

require 'inc/header.php';

?>

<section class="auth">

    <form class="form" method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e($csrf) ?>">

        <p class="eyebrow">
            PEMULIHAN AKUN
        </p>

        <h1>Lupa Password</h1><br>

        <?php if ($err): ?>

            <p class="error">
                <?= e($err) ?>
            </p>

        <?php endif; ?>

        <?php if ($ok): ?>

            <div class="reset-success">

                <strong>✓ Silakan periksa email Anda</strong>

                <p>
                    link reset password
                    akan dikirim ke email Anda.
                    Periksa kotak masuk atau folder Spam.
                </p>

                <small>
                    Link berlaku selama 30 menit.
                </small>

            </div>

        <?php endif; ?>

        <label>Masukkan Email</label>

        <input
            type="email"
            name="email"
            value="<?= e($email) ?>"
            autocomplete="email"
            required>

        <button class="btn" type="submit">
            Kirim
        </button>

        <p>
            Ingat password?
            <a href="login.php">Kembali Masuk</a>
        </p>

    </form>

</section>

<?php require 'inc/footer.php'; ?>