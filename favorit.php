<?php

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/classes/Favorit.php';
require_once __DIR__ . '/inc/functions.php';

// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_login();

if (admin()) {

    header('Location: admin/index.php');
    exit;
}

// PBO - Object: membuat instance class.
$favorit = new Favorit($conn);

$uid = (int)$_SESSION['user']['id_user'];

$data = $favorit->tampilByUser($uid);
$jumlah = $favorit->hitungByUser($uid);

// Token CSRF
// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_favorit'])) {

    $_SESSION['csrf_favorit'] =
        bin2hex(random_bytes(32));
}

$tokenFavorit = $_SESSION['csrf_favorit'];

$pesan = $_SESSION['pesan_favorit'] ?? '';
$status = $_SESSION['status_favorit'] ?? '';

unset(
    $_SESSION['pesan_favorit'],
    $_SESSION['status_favorit']
);

$title = 'Favorit';
$prefix = '';

require __DIR__ . '/inc/header.php';

?>

<section class="wrap section">

    <div class="heading">

        <div>

            <p class="eyebrow">
                DESTINASI PILIHANMU
            </p>

            <h1>Wisata Favorit</h1>

            <p class="muted">
                <?= $jumlah ?> wisata tersimpan
            </p>

        </div>

        <a class="btn" href="wisata.php">
            Jelajahi Wisata
        </a>

    </div>

    <?php if ($pesan): ?>

        <p class="<?= $status === 'ok' ? 'ok' : 'error' ?>">
            <?= e($pesan) ?>
        </p>

    <?php endif; ?>

    <?php if ($jumlah === 0): ?>

        <div class="empty"
             style="text-align:center; padding:40px 15px;">

            <div style="font-size:45px;">
                ♡
            </div>

            <h2>Belum ada wisata favorit</h2>

            <p>
                Simpan destinasi wisata yang kamu sukai
                agar mudah ditemukan kembali.
            </p>

            <a class="btn" href="wisata.php">
                Cari Wisata
            </a>

        </div>

    <?php endif; ?>

    <div class="cards">

        <?php while ($w = $data->fetch_assoc()): ?>

            <article class="card">

                <img
                    src="<?= e($w['foto'] ?: 'assets/img/no-image.svg') ?>"
                    alt="<?= e($w['nama_wisata']) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                    data-fallback="assets/img/no-image.svg">

                <div class="pad">

                    <span class="tag">
                        <?= e($w['nama_kategori']) ?>
                    </span>

                    <h3>
                        <?= e($w['nama_wisata']) ?>
                    </h3>

                    <p>
                        <?= e($w['alamat']) ?>
                    </p>

                    <div style="display:flex;
                                justify-content:space-between;
                                align-items:center;
                                gap:10px;
                                margin-top:15px;">

                        <a href="detail.php?id=<?= (int)$w['id_wisata'] ?>">
                            Lihat detail →
                        </a>

                        <form
                            action="proses/hapus_favorit.php"
                            method="post"
                            onsubmit="return confirm('Hapus wisata ini dari favorit?')">

                            <input type="hidden"
                                   name="csrf"
                                   value="<?= e($tokenFavorit) ?>">

                            <input type="hidden"
                                   name="id_wisata"
                                   value="<?= (int)$w['id_wisata'] ?>">

                            <input type="hidden"
                                   name="asal"
                                   value="favorit">

                            <button
                                type="submit"
                                style="background:none;
                                       border:none;
                                       color:#dc3545;
                                       cursor:pointer;">

                                ♥ Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </article>

        <?php endwhile; ?>

    </div>

</section>

<?php require __DIR__ . '/inc/footer.php'; ?>