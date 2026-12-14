<?php

// PBO - Use: mengimpor class dari namespace.
use App\Statistik\Dashboard;
use App\Statistik\StatistikWisata;
use App\Statistik\StatistikPengguna;
use App\Statistik\StatistikUlasan;

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../inc/functions.php';

require_once __DIR__ . '/../classes/statistik/Dashboard.php';
require_once __DIR__ . '/../classes/statistik/StatistikWisata.php';
require_once __DIR__ . '/../classes/statistik/StatistikPengguna.php';
require_once __DIR__ . '/../classes/statistik/StatistikUlasan.php';

// Memastikan hanya admin yang dapat mengakses
// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// Membuat objek Dashboard
// PBO - Object: membuat instance class.
$dashboard = new Dashboard();

// Menambahkan objek statistik
$dashboard->tambahStatistik(
    new StatistikWisata($conn)
);

$dashboard->tambahStatistik(
    new StatistikPengguna($conn)
);

$dashboard->tambahStatistik(
    new StatistikUlasan($conn)
);

// Mengambil seluruh data statistik
$dataStatistik = $dashboard->tampilkan();

$title = 'Dashboard Admin';
$prefix = '../';

require __DIR__ . '/../inc/header.php';

?>

<section class="wrap section">

    <p class="eyebrow">
        PANEL ADMIN
    </p>

    <h1>Dashboard</h1>

    <p>
        Selamat datang,
        <?= e($_SESSION['user']['nama']) ?>
    </p>

    <div class="stats">

        <?php foreach ($dataStatistik as $data): ?>

            <div>

                <small>
                    <?= e($data['label']) ?>
                </small>

                <b>
                    <?= (int)$data['jumlah'] ?>
                </b>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="admin-links">

        <a href="wisata.php">
            Kelola wisata →
        </a>

        <a href="kategori.php">
            Kelola kategori →
        </a>

        <a href="ulasan.php">
            Kelola ulasan →
        </a>

        <a href="pengguna.php">
            Data pengguna →
        </a>

    </div>

</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>