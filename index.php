<?php

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/classes/Wisata.php';
require_once __DIR__ . '/classes/Kategori.php';
require_once __DIR__ . '/inc/functions.php';

// PBO - Object: membuat instance class.
$wisata = new Wisata($conn);
$kategori = new Kategori($conn);

$res = $wisata->rekomendasi();
$cats = $kategori->tampilSemua();

$title = 'Beranda';
$prefix = '';

require __DIR__ . '/inc/header.php';

?>

<section class="hero">

    <div class="wrap">

        <p class="eyebrow">
            JELAJAHI KOTA PANGKAL PERJUANGAN
        </p>

        <h1>
            Temukan tempat menarik di
            <em>Karawang.</em>
        </h1>

        <p>
            Informasi destinasi, lokasi,
            dan pengalaman wisata lokal.
        </p>

        <form class="search" action="wisata.php">

            <input
                name="cari"
                placeholder="Cari tempat wisata...">

            <button class="btn" type="submit">
                Cari Wisata
            </button>

        </form>

    </div>

</section>

<!-- Kategori wisata -->

<section class="wrap section">

    <div class="heading">

        <div>

            <p class="eyebrow">
                TEMUKAN SESUAI MINAT
            </p>

            <h2>Kategori wisata</h2>

        </div>

    </div>

    <div class="cats">

        <?php while ($c = $cats->fetch_assoc()): ?>

            <a class="cat"
               href="wisata.php?kategori=<?= (int)$c['id_kategori'] ?>">

                <b>
                    ✦ <?= e($c['nama_kategori']) ?>
                </b>

                <small>
                    Jelajahi pilihan wisata
                </small>

            </a>

        <?php endwhile; ?>

    </div>

</section>

<!-- Rekomendasi wisata -->

<section class="soft">

    <div class="wrap section">

        <div class="heading">

            <h2>Rekomendasi wisata</h2>

            <a href="wisata.php">
                Lihat semua →
            </a>

        </div>

        <div class="cards wisata-cards">

            <?php while ($w = $res->fetch_assoc()): ?>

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

                        <!-- Kategori wisata -->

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

                        <!-- Tombol Lihat Detail -->

                        <a class="btn small wisata-detail"
                           href="detail.php?id=<?= (int)$w['id_wisata'] ?>">

                            Lihat Detail

                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

        </div>

    </div>

</section>

<?php require __DIR__ . '/inc/footer.php'; ?>