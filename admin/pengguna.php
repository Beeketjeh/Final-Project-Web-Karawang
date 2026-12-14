<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/User.php';
require '../inc/functions.php';

// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// PBO - Object: membuat instance class.
$user = new User($conn);

$data = $user->tampilSemua();

$title = 'Pengguna';
$prefix = '../';

require '../inc/header.php';

?>

<section class="wrap section">

    <h1>Data Pengguna</h1>

    <div class="table">

        <table>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Terdaftar</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($u = $data->fetch_assoc()): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= e($u['nama']) ?></td>

                    <td><?= e($u['email']) ?></td>

                    <td><?= e($u['role']) ?></td>

                    <td><?= e($u['created_at']) ?></td>

                </tr>

            <?php endwhile; ?>

        </table>

    </div>

</section>

<?php require '../inc/footer.php'; ?>