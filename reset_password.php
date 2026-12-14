<?php

require_once 'config/koneksi.php';
require_once 'classes/PasswordReset.php';
require 'inc/functions.php';

header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

// PBO - Object: membuat instance class.
$reset = new PasswordReset($conn);

$err = '';

$token = $_POST['token'] ?? $_GET['token'] ?? '';

if (!is_string($token)) {
    $token = '';
}

$data = $reset->validasiToken($token);

// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_reset'])) {
    $_SESSION['csrf_reset'] = bin2hex(random_bytes(32));
}

$csrf = $_SESSION['csrf_reset'];

// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    $csrfPost = $_POST['csrf'] ?? '';

    if (
        !is_string($csrfPost) ||
        !hash_equals($csrf, $csrfPost)
    ) {

        $err = 'Permintaan tidak valid.';

    } elseif (!$data) {

        $err = 'Token tidak valid atau sudah kedaluwarsa.';

    } elseif (
        !is_string($password) ||
        !is_string($konfirmasi) ||
        strlen($password) < 8 ||
        strlen($password) > 72
    ) {

        $err = 'Password minimal 8 karakter dan maksimal 72 byte.';

    } elseif ($password !== $konfirmasi) {

        $err = 'Konfirmasi password tidak sesuai.';

    } else {

        if ($reset->resetPassword($token, $password)) {

            unset($_SESSION['csrf_reset']);

            $_SESSION['reset_success'] =
                'Password berhasil diperbarui.';

            $app = require 'config/app.php';

            header(
                'Location: ' .
                rtrim($app['base_url'], '/') .
                '/login.php',
                true,
                303
            );

            exit;

        } else {

            $err = 'Reset password gagal. Silakan coba kembali.';

        }
    }
}
$title = 'Reset Password';
$prefix = '';

require 'inc/header.php';

?>

<section class="auth">

    <form class="form reset-form" method="post">

        <p class="eyebrow">PEMULIHAN AKUN</p>

        <h1>Reset Password</h1>

        <?php if ($err): ?>

            <p class="error">
                <?= e($err) ?>
            </p>

        <?php endif; ?>

        <?php if (!$data): ?>

            <p class="error">
                Link reset password tidak valid,
                sudah digunakan, atau kedaluwarsa.
            </p>

            <a class="btn" href="forgot_password.php">
                Minta Link Baru
            </a>

        <?php else: ?>

            <p>
                Masukkan password baru untuk akun
                Explore Karawang Anda.
            </p>

            <input
                type="hidden"
                name="csrf"
                value="<?= e($csrf) ?>">

            <input
                type="hidden"
                name="token"
                value="<?= e($token) ?>">

            <label for="password">
                Password Baru
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password baru"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                required>

            <small
                class="password-note"
                id="passwordNote">
                Minimal 8 karakter.
            </small>

            <label for="konfirmasi">
                Konfirmasi Password Baru
            </label>

            <input
                type="password"
                id="konfirmasi"
                name="konfirmasi"
                placeholder="Masukkan ulang password baru"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                required>

            <label class="show-password">

                <input
                    type="checkbox"
                    id="showPassword">

                Tampilkan password

            </label>

            <button class="btn" type="submit">
                Simpan Password Baru
            </button>

        <?php endif; ?>

        <p class="reset-back">
            <a href="login.php">
                Kembali Masuk
            </a>
        </p>

    </form>

</section>

<script>
(function () {

    const password = document.getElementById('password');
    const konfirmasi = document.getElementById('konfirmasi');
    const passwordNote = document.getElementById('passwordNote');
    const showPassword = document.getElementById('showPassword');

    if (!password || !passwordNote) {
        return;
    }

    // Memeriksa jumlah karakter password
    function cekPassword() {

        passwordNote.hidden = password.value.length >= 8;

    }

    password.addEventListener('input', cekPassword);
    password.addEventListener('change', cekPassword);

    cekPassword();

    // Menampilkan dan menyembunyikan password
    if (showPassword && konfirmasi) {

        showPassword.addEventListener('change', function () {

            const tipe = this.checked ? 'text' : 'password';

            password.type = tipe;
            konfirmasi.type = tipe;

        });

    }

})();
</script>

<?php require 'inc/footer.php'; ?>