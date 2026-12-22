<?php

require_once 'config/koneksi.php';
require_once 'classes/Wisata.php';
require_once 'classes/Ulasan.php';
require_once 'classes/Favorit.php';
require 'inc/functions.php';

// PBO - Object: membuat instance class.
$wisata = new Wisata($conn);
$ulasan = new Ulasan($conn);
$favorit = new Favorit($conn);

$id = (int)($_GET['id'] ?? 0);

// Mengambil detail wisata
$w = $wisata->tampilById($id);

if (!$w) {
    exit('Data wisata tidak ditemukan.');
}

$title = $w['nama_wisata'];
$prefix = '';

// Mengambil data ulasan
$r = $ulasan->tampilByWisata($id);
$stat = $ulasan->statistik($id);

// Memeriksa status favorit
$sudahFavorit = false;

if (login() && !admin()) {

    $uid = (int)$_SESSION['user']['id_user'];

    $sudahFavorit = $favorit->sudahFavorit(
        $uid,
        $id
    );
}

// Token keamanan ulasan
// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_ulasan'])) {

    $_SESSION['csrf_ulasan'] =
        bin2hex(random_bytes(32));
}

$token = $_SESSION['csrf_ulasan'];

// Token keamanan favorit
// PEMROGRAMAN WEB - Session dan CSRF: menyiapkan token keamanan.
if (empty($_SESSION['csrf_favorit'])) {

    $_SESSION['csrf_favorit'] =
        bin2hex(random_bytes(32));
}

$tokenFavorit = $_SESSION['csrf_favorit'];

// Notifikasi ulasan
$pesan = $_SESSION['pesan_ulasan'] ?? '';
$status = $_SESSION['status_ulasan'] ?? '';

unset(
    $_SESSION['pesan_ulasan'],
    $_SESSION['status_ulasan']
);

// Notifikasi favorit
$pesanFavorit = $_SESSION['pesan_favorit'] ?? '';
$statusFavorit = $_SESSION['status_favorit'] ?? '';

unset(
    $_SESSION['pesan_favorit'],
    $_SESSION['status_favorit']
);

// Mengambil ulasan yang akan diedit
$editId = (int)($_GET['edit_ulasan'] ?? 0);
$editReview = null;

if (login() && !admin() && $editId > 0) {

    $uid = (int)$_SESSION['user']['id_user'];

    $editReview = $ulasan->tampilMilikUser(
        $editId,
        $uid,
        $id
    );
}

require 'inc/header.php';

?>

<section class="wrap section">

    <a href="wisata.php">← Kembali</a>

    <div class="detail">

        <img
            src="<?= e($w['foto'] ?: 'assets/img/no-image.svg') ?>"
            alt="<?= e($w['nama_wisata']) ?>"
            referrerpolicy="no-referrer"
            data-fallback="assets/img/no-image.svg">

        <div>

            <span class="tag">
                <?= e($w['nama_kategori']) ?>
            </span>

            <h1><?= e($w['nama_wisata']) ?></h1>

            <?php if ($stat['jumlah'] > 0): ?>

                <p>

                    <span style="color:#e5a100;">
                        ★
                    </span>

                    <b>
                        <?= number_format(
                            (float)$stat['rata_rata'],
                            1,
                            ',',
                            '.'
                        ) ?>/5
                    </b>

                    (<?= (int)$stat['jumlah'] ?> ulasan)

                </p>

            <?php else: ?>

                <p>Belum ada rating dan ulasan.</p>

            <?php endif; ?>

            <p>
                📍 <?= e($w['alamat']) ?>
            </p>

            <?php
            $linkMaps = trim($w['link_maps'] ?? '');

            if (
                $linkMaps === '' &&
                isset($w['latitude'], $w['longitude'])
            ) {

                $linkMaps = 'https://www.google.com/maps/search/?api=1&query='
                    . urlencode($w['latitude'] . ',' . $w['longitude']);
            }
            ?>

            <?php if (
                filter_var($linkMaps, FILTER_VALIDATE_URL) &&
                in_array(parse_url($linkMaps, PHP_URL_SCHEME), ['https', 'http'], true)
            ): ?>

                <p>
                    <a class="btn"
                        href="<?= e($linkMaps) ?>"
                        target="_blank"
                        rel="noopener noreferrer">

                        📍 Lihat Lokasi

                    </a>
                </p>

            <?php else: ?>

                <p>Lokasi Google Maps belum tersedia.</p>

            <?php endif; ?>
            <p>
                <b>Jam operasional:</b>
                <?= e($w['jam_operasional'] ?: 'Belum tersedia') ?>
            </p>

            <h3>Deskripsi</h3>

            <p><?= nl2br(e($w['deskripsi'])) ?></p>

            <!-- NOTIFIKASI FAVORIT -->

            <?php if ($pesanFavorit): ?>

                <p class="<?= $statusFavorit === 'ok'
                                ? 'ok' : 'error' ?>">

                    <?= e($pesanFavorit) ?>

                </p>

            <?php endif; ?>

            <!-- FITUR FAVORIT -->

            <?php if (login() && !admin()): ?>

                <?php if ($sudahFavorit): ?>

                    <form
                        action="proses/hapus_favorit.php"
                        method="post">

                        <input type="hidden"
                            name="csrf"
                            value="<?= e($tokenFavorit) ?>">

                        <input type="hidden"
                            name="id_wisata"
                            value="<?= $id ?>">

                        <input type="hidden"
                            name="asal"
                            value="detail">

                        <button
                            class="btn pale"
                            type="submit"
                            style="color:#dc3545;">

                            ♥ Tersimpan di Favorit

                        </button>

                    </form>

                    <p>
                        <a href="favorit.php">
                            Lihat daftar favorit →
                        </a>
                    </p>

                <?php else: ?>

                    <form
                        action="proses/favorit.php"
                        method="post">

                        <input type="hidden"
                            name="csrf"
                            value="<?= e($tokenFavorit) ?>">

                        <input type="hidden"
                            name="id_wisata"
                            value="<?= $id ?>">

                        <button class="btn" type="submit">

                            ♡ Simpan Favorit

                        </button>

                    </form>

                <?php endif; ?>

            <?php elseif (!login()): ?>

                <p>
                    <a href="login.php">Masuk</a>
                    untuk memberi ulasan atau
                    menyimpan favorit.
                </p>

            <?php endif; ?>

        </div>

    </div>

    <!-- BAGIAN ULASAN -->

    <div class="review" id="ulasan">

        <h2>Ulasan pengunjung</h2>

        <?php if ($pesan): ?>

            <p class="<?= $status === 'ok' ? 'ok' : 'error' ?>">
                <?= e($pesan) ?>
            </p>

        <?php endif; ?>

        <!-- FORM TAMBAH ULASAN -->

        <?php if (login() && !admin()): ?>

            <form
                class="form"
                action="proses/ulasan.php"
                method="post">

                <input type="hidden"
                    name="csrf"
                    value="<?= e($token) ?>">

                <input type="hidden"
                    name="aksi"
                    value="tambah">

                <input type="hidden"
                    name="id_wisata"
                    value="<?= $id ?>">

                <label>Rating</label>

                <select name="rating" required>

                    <option value="">
                        Pilih rating
                    </option>

                    <?php for ($i = 5; $i >= 1; $i--): ?>

                        <option value="<?= $i ?>">
                            <?= $i ?> / 5
                        </option>

                    <?php endfor; ?>

                </select>

                <label>Komentar</label>

                <textarea
                    name="komentar"
                    required></textarea>

                <button class="btn" type="submit">
                    Kirim Ulasan
                </button>

            </form>

        <?php endif; ?>

        <?php if ($r->num_rows === 0): ?>

            <p>Belum ada ulasan untuk wisata ini.</p>

        <?php endif; ?>

        <!-- DAFTAR ULASAN -->

        <?php while ($x = $r->fetch_assoc()): ?>

            <div
                class="review-item"
                id="ulasan-<?= (int)$x['id_ulasan'] ?>">

                <div style="display:flex;
                            justify-content:space-between;
                            align-items:center;
                            gap:10px;">

                    <b>
                        <?= e($x['nama']) ?>
                        · ★ <?= (int)$x['rating'] ?>/5
                    </b>

                    <!-- MENU TITIK TIGA -->

                    <?php if (
                        login() &&
                        !admin() &&
                        (int)$x['id_user'] ===
                        (int)$_SESSION['user']['id_user']
                    ): ?>

                        <details style="position:relative;">

                            <summary style="cursor:pointer;
                                            list-style:none;
                                            font-size:23px;
                                            padding:0 8px;">

                                ⋮

                            </summary>

                            <div style="position:absolute;
                                        right:0;
                                        top:100%;
                                        z-index:10;
                                        background:white;
                                        border:1px solid #ddd;
                                        border-radius:8px;
                                        padding:8px;
                                        min-width:140px;
                                        box-shadow:0 4px 12px rgba(0,0,0,0.12);">

                                <a href="detail.php?id=<?= $id ?>&edit_ulasan=<?= (int)$x['id_ulasan'] ?>#ulasan-<?= (int)$x['id_ulasan'] ?>"
                                    style="display:block;
                                          padding:8px;
                                          text-decoration:none;
                                          color:inherit;">

                                    ✏️ Edit

                                </a>

                                <form
                                    action="proses/ulasan.php"
                                    method="post"
                                    onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">

                                    <input type="hidden"
                                        name="csrf"
                                        value="<?= e($token) ?>">

                                    <input type="hidden"
                                        name="aksi"
                                        value="hapus">

                                    <input type="hidden"
                                        name="id_ulasan"
                                        value="<?= (int)$x['id_ulasan'] ?>">

                                    <input type="hidden"
                                        name="id_wisata"
                                        value="<?= $id ?>">

                                    <button
                                        type="submit"
                                        style="display:block;
                                               width:100%;
                                               text-align:left;
                                               padding:8px;
                                               border:none;
                                               background:none;
                                               color:#dc3545;
                                               cursor:pointer;">

                                        🗑 Hapus

                                    </button>

                                </form>

                            </div>

                        </details>

                    <?php endif; ?>

                </div>

                <p><?= nl2br(e($x['komentar'])) ?></p>

                <small><?= e($x['created_at']) ?></small>

                <!-- FORM EDIT ULASAN -->

                <?php if (
                    $editReview &&
                    (int)$editReview['id_ulasan'] ===
                    (int)$x['id_ulasan']
                ): ?>

                    <form
                        class="form"
                        action="proses/ulasan.php"
                        method="post"
                        style="margin-top:15px;">

                        <input type="hidden"
                            name="csrf"
                            value="<?= e($token) ?>">

                        <input type="hidden"
                            name="aksi"
                            value="edit">

                        <input type="hidden"
                            name="id_ulasan"
                            value="<?= (int)$x['id_ulasan'] ?>">

                        <input type="hidden"
                            name="id_wisata"
                            value="<?= $id ?>">

                        <label>Edit Rating</label>

                        <select name="rating" required>

                            <?php for ($i = 5; $i >= 1; $i--): ?>

                                <option value="<?= $i ?>"
                                    <?= (int)$editReview['rating'] === $i
                                        ? 'selected' : '' ?>>

                                    <?= $i ?> / 5

                                </option>

                            <?php endfor; ?>

                        </select>

                        <label>Edit Komentar</label>

                        <textarea name="komentar" required><?= e($editReview['komentar']) ?></textarea>

                        <button type="submit" class="btn">

                            Simpan Perubahan

                        </button>

                        <a href="detail.php?id=<?= $id ?>#ulasan"
                            style="margin-left:10px;">

                            Batal

                        </a>

                    </form>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    </div>

</section>

<?php require 'inc/footer.php'; ?>