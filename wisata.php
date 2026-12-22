<?php

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/classes/Wisata.php';
require_once __DIR__ . '/classes/Kategori.php';
require_once __DIR__ . '/inc/functions.php';

// Membuat objek
// PBO - Object: membuat instance class.
$wisata = new Wisata($conn);
$kategori = new Kategori($conn);

// Mengambil kata kunci dan kategori
$cari = Security::teks($_GET['cari'] ?? '');
$kid = Security::integer($_GET['kategori'] ?? 0);

if ($kid === false || $kid < 0) {
    $kid = 0;
}

// Pencarian menggunakan Linear Search
// DAA - Memanggil pencarian Linear Search.
$data = $wisata->cari($cari, $kid);

// Mengambil daftar kategori
$cats = $kategori->tampilSemua();

// Statistik algoritma
// DAA - Menampilkan metrik hasil, pemeriksaan dan waktu pencarian.
$jumlah = count($data);
$pemeriksaan = $wisata->getJumlahPemeriksaan();
$waktu = $wisata->getWaktuEksekusi();

$title = 'Wisata';
$prefix = '';

require __DIR__ . '/inc/header.php';

?>

<section class="wrap section">

    <p class="eyebrow"></p>

    <h1>Jelajahi Wisata Karawang</h1>

    <p>Temukan destinasi wisata menarik di Karawang.</p>

    <!-- Form pencarian -->

    <form class="filters" method="get" action="wisata.php">

        <input
            type="search"
            name="cari"
            placeholder="Cari wisata..."
            value="<?= e($cari) ?>">

        <select name="kategori">

            <option value="0">Semua Kategori</option>

            <?php while ($k = $cats->fetch_assoc()): ?>

                <option
                    value="<?= (int)$k['id_kategori'] ?>"
                    <?= $kid === (int)$k['id_kategori']
                        ? 'selected' : '' ?>>

                    <?= e($k['nama_kategori']) ?>

                </option>

            <?php endwhile; ?>

        </select>

        <button class="btn" type="submit">
            Cari
        </button>

    </form>

    <!-- Jumlah hasil pencarian -->

    <p class="muted">

        <?= $jumlah ?> destinasi wisata ditemukan.

        <?php if ($cari !== '' || $kid > 0): ?>

            <a href="wisata.php">Reset pencarian</a>

        <?php endif; ?>

    </p>

    <!-- Daftar wisata -->

    <?php if ($jumlah === 0): ?>

        <div class="empty">
            Destinasi wisata tidak ditemukan.
        </div>

    <?php else: ?>

        <div class="cards wisata-cards">

            <?php foreach ($data as $w): ?>

                <article class="card">

                    <!-- Gambar wisata -->

                    <a class="wisata-foto"
                       href="detail.php?id=<?= (int)$w['id_wisata'] ?>">

                        <img
                            src="<?= e($w['foto'] ?: 'assets/img/no-image.svg') ?>"
                            alt="<?= e($w['nama_wisata']) ?>"
                            loading="lazy"
                            referrerpolicy="no-referrer"
                            data-fallback="assets/img/no-image.svg">

                    </a>

                    <div class="pad wisata-isi">

                        <!-- Kategori -->

                        <span class="tag wisata-kategori">
                            <?= e($w['nama_kategori']) ?>
                        </span>

                        <!-- Nama wisata -->

                        <h3 class="wisata-nama"
                            title="<?= e($w['nama_wisata']) ?>">

                            <?= e($w['nama_wisata']) ?>

                        </h3>

                        <!-- Alamat wisata -->

                        <p class="wisata-alamat"
                           title="<?= e($w['alamat']) ?>">

                            <?= e($w['alamat']) ?>

                        </p>

                        <!-- Rating wisata -->

                        <p class="wisata-rating">

                            <?php if (isset($w['rating'])): ?>

                                ⭐ <?= e($w['rating']) ?>

                                <?php if (isset($w['jumlah_ulasan'])): ?>

                                    (<?= number_format(
                                        (int)$w['jumlah_ulasan'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?> ulasan)

                                <?php endif; ?>

                            <?php else: ?>

                                Belum ada rating

                            <?php endif; ?>

                        </p>

                        <!-- Tombol detail -->

                        <a class="btn small wisata-detail"
                           href="detail.php?id=<?= (int)$w['id_wisata'] ?>">

                            Lihat Detail

                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <!-- Informasi algoritma Linear Search -->

    <?php if ($cari !== '' || $kid > 0): ?>

        <details class="wisata-algoritma">

            <summary>Informasi pencarian</summary>

            <p>Algoritma: Linear Search</p>

            <p>Data diperiksa: <?= $pemeriksaan ?></p>

            <p>Data ditemukan: <?= $jumlah ?></p>

            <p>
                Waktu eksekusi:
                <?= number_format($waktu, 4, ',', '.') ?> ms
            </p>

            <p>Kompleksitas pemeriksaan: O(n)</p>

        </details>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/inc/footer.php'; ?>