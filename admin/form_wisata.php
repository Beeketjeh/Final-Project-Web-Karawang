<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../classes/Wisata.php';
require_once __DIR__ . '/../classes/Kategori.php';
require_once __DIR__ . '/../inc/functions.php';

// Hak akses khusus admin
// PEMROGRAMAN WEB - Kontrol akses halaman.
wajib_admin();

// Membuat objek
// PBO - Object: membuat instance class.
$wisata = new Wisata($conn);
$kategori = new Kategori($conn);

// Token CSRF
$token = Security::token('csrf_form_wisata');

// Mengambil ID wisata
$id = Security::integer($_GET['id'] ?? 0);

if ($id === false || $id < 0) {
    exit('ID wisata tidak valid.');
}

// Data awal form
$item = [
    'nama_wisata' => '',
    'id_kategori' => 0,
    'alamat' => '',
    'link_maps' => '',
    'jam_operasional' => '',
    'foto' => '',
    'deskripsi' => ''
];

// Mengambil data jika mode edit
if ($id > 0) {

    $item = $wisata->tampilById($id);

    if (!$item) {
        exit('Data wisata tidak ditemukan.');
    }
}

$err = '';

// Proses penyimpanan
// PEMROGRAMAN WEB - Form Handling: memproses request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi token CSRF
    // PEMROGRAMAN WEB - Keamanan CSRF: memvalidasi token.
    if (!Security::validasiToken(
        'csrf_form_wisata',
        $_POST['csrf'] ?? ''
    )) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }

    // Mengambil data dari form
    $fotoLama = $item['foto'] ?? '';

    $nama = Security::teks(
        $_POST['nama_wisata'] ?? ''
    );

    $kid = Security::integer(
        $_POST['id_kategori'] ?? ''
    );

    $alamat = Security::teks(
        $_POST['alamat'] ?? ''
    );

    $linkMaps = Security::teks(
        $_POST['link_maps'] ?? '');

    $jam = Security::teks(
        $_POST['jam_operasional'] ?? ''
    );

    $foto = Security::teks(
        $_POST['foto'] ?? ''
    );

    $desk = Security::teks(
        $_POST['deskripsi'] ?? ''
    );

    // Mempertahankan input jika terjadi error
    $item = [
        'nama_wisata' => $nama,
        'id_kategori' => $kid,
        'alamat' => $alamat,
        'link_maps' => $linkMaps,
        'jam_operasional' => $jam,
        'foto' => $foto,
        'deskripsi' => $desk
    ];

    $adaUploadFoto = isset($_FILES['foto_file'])
        && is_array($_FILES['foto_file'])
        && (int)($_FILES['foto_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

    $fotoBaruPath = null;

    // Validasi data
    if ($nama === '') {

        $err = 'Nama wisata wajib diisi.';

    } elseif (mb_strlen($nama) > 150) {

        $err = 'Nama wisata maksimal 150 karakter.';

    } elseif ($kid === false || $kid <= 0) {

        $err = 'Kategori wajib dipilih.';

    } elseif (!$kategori->tampilById($kid)) {

        $err = 'Kategori tidak ditemukan.';

    } elseif ($alamat === '') {

        $err = 'Alamat wisata wajib diisi.';

    } elseif (mb_strlen($jam) > 100) {

        $err = 'Jam operasional maksimal 100 karakter.';

    } elseif (!$adaUploadFoto && mb_strlen($foto) > 255) {

        $err = 'Alamat foto maksimal 255 karakter.';

    } elseif ($desk === '') {

        $err = 'Deskripsi wisata wajib diisi.';

    } else {

        // Proses upload foto jika file dipilih
        if ($adaUploadFoto) {

            $file = $_FILES['foto_file'];
            $errorUpload = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
            $maxSize = 2 * 1024 * 1024; // 2 MB

            $allowedMime = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif'
            ];

            if (
                $errorUpload === UPLOAD_ERR_INI_SIZE
                || $errorUpload === UPLOAD_ERR_FORM_SIZE
            ) {

                $err = 'Ukuran foto maksimal 2 MB.';

            } elseif (
                $errorUpload !== UPLOAD_ERR_OK
                || !isset($file['tmp_name'])
                || !is_uploaded_file($file['tmp_name'])
            ) {

                $err = 'Upload foto gagal. Silakan coba kembali.';

            } elseif ((int)($file['size'] ?? 0) <= 0 || (int)$file['size'] > $maxSize) {

                $err = 'Ukuran foto harus lebih dari 0 dan maksimal 2 MB.';

            } else {

                $infoGambar = @getimagesize($file['tmp_name']);
                $mime = '';

                if (function_exists('finfo_open')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    if ($finfo !== false) {
                        $mime = (string)finfo_file($finfo, $file['tmp_name']);
                        finfo_close($finfo);
                    }
                } elseif (is_array($infoGambar) && isset($infoGambar['mime'])) {
                    $mime = (string)$infoGambar['mime'];
                }

                if ($infoGambar === false || !isset($allowedMime[$mime])) {

                    $err = 'Format foto harus JPG, PNG, WebP, atau GIF.';

                } else {

                    $uploadDir = __DIR__ . '/../assets/img/wisata';

                    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {

                        $err = 'Folder upload foto tidak dapat dibuat.';

                    } else {

                        $namaFile = 'wisata_' . bin2hex(random_bytes(8)) . '.' . $allowedMime[$mime];
                        $targetPath = $uploadDir . '/' . $namaFile;

                        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {

                            $err = 'Gagal menyimpan file foto ke server.';

                        } else {

                            $fotoBaruPath = $targetPath;
                            $foto = 'assets/img/wisata/' . $namaFile;
                            $item['foto'] = $foto;
                        }
                    }
                }
            }
        }

        if ($err === '') {

            try {

                if ($id > 0) {

                    // Proses update wisata
                    $berhasil = $wisata->edit(
                        $id,
                        $kid,
                        $nama,
                        $alamat,
                        $jam,
                        $foto,
                        $desk,
                        $linkMaps
                    );

                } else {

                    // Proses tambah wisata
                    $berhasil = $wisata->tambah(
                        $kid,
                        $nama,
                        $alamat,
                        $jam,
                        $foto,
                        $desk,
                        $linkMaps
                    );
                }

                if ($berhasil) {

                    // Hapus file foto lama jika diganti dengan upload baru
                    if (
                        $id > 0
                        && $fotoBaruPath !== null
                        && $fotoLama !== ''
                        && $fotoLama !== $foto
                        && preg_match('~^assets/img/wisata/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp|gif)$~iD', $fotoLama)
                    ) {
                        $baseDir = realpath(__DIR__ . '/../assets/img/wisata');
                        $oldReal = realpath(__DIR__ . '/../' . $fotoLama);

                        if (
                            $baseDir !== false
                            && $oldReal !== false
                            && str_starts_with($oldReal, $baseDir . DIRECTORY_SEPARATOR)
                            && is_file($oldReal)
                        ) {
                            @unlink($oldReal);
                        }
                    }

                    $_SESSION['sukses_wisata'] =
                        $id > 0
                        ? 'Data wisata berhasil diperbarui.'
                        : 'Data wisata berhasil ditambahkan.';

                    header('Location: wisata.php');
                    exit;

                } else {

                    if ($fotoBaruPath !== null && is_file($fotoBaruPath)) {
                        @unlink($fotoBaruPath);
                    }

                    $err = 'Data wisata gagal disimpan.';
                }

            } catch (mysqli_sql_exception $ex) {

                if ($fotoBaruPath !== null && is_file($fotoBaruPath)) {
                    @unlink($fotoBaruPath);
                }

                error_log($ex->getMessage());

                $err = 'Terjadi kesalahan saat menyimpan data.';
            }
        }
    }
}

// Mengambil daftar kategori
$cats = $kategori->tampilSemua();

// Judul halaman
$title = $id > 0
    ? 'Edit Wisata'
    : 'Tambah Wisata';

$prefix = '../';

require __DIR__ . '/../inc/header.php';

?>

<section class="wrap section narrow">

    <p class="eyebrow">PANEL ADMIN</p>

    <h1><?= e($title) ?></h1>

    <?php if ($err): ?>

        <p class="error">
            <?= e($err) ?>
        </p>

    <?php endif; ?>

    <form class="form" method="post" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf"
            value="<?= e($token) ?>">

        <label>Nama wisata</label>

        <input
            type="text"
            name="nama_wisata"
            value="<?= e($item['nama_wisata']) ?>"
            maxlength="150"
            required>

        <label>Kategori</label>

        <select name="id_kategori" required>

            <option value="">
                Pilih kategori
            </option>

            <?php while ($k = $cats->fetch_assoc()): ?>

                <option
                    value="<?= (int)$k['id_kategori'] ?>"
                    <?= (int)$item['id_kategori']
                        === (int)$k['id_kategori']
                        ? 'selected' : '' ?>>

                    <?= e($k['nama_kategori']) ?>

                </option>

            <?php endwhile; ?>

        </select>

        <label>Alamat</label>

        <textarea
            name="alamat"
            rows="3"
            required><?= e($item['alamat']) ?></textarea>
            
        <label>Link Google Maps</label>

        <input
            type="url"
            name="link_maps"
            value="<?= e($item['link_maps'] ?? '') ?>"
            placeholder="Masukkan link Google Maps">

        <label>Jam operasional</label>

        <input
            type="text"
            name="jam_operasional"
            value="<?= e($item['jam_operasional']) ?>"
            placeholder="Contoh: 08.00 - 17.00"
            maxlength="100">

        <label for="foto_file">Upload foto wisata</label>

        <input
            type="file"
            id="foto_file"
            name="foto_file"
            accept="image/jpeg,image/png,image/webp,image/gif">

        <small class="muted">
            Disarankan upload foto langsung agar tidak hilang (maks. 2 MB; JPG, PNG, WebP, GIF).
        </small>

        <?php
        $previewSrc = '';
        $fotoSaatIni = (string)($item['foto'] ?? '');

        if ($fotoSaatIni !== '') {
            if (
                filter_var($fotoSaatIni, FILTER_VALIDATE_URL)
                && in_array(strtolower((string)parse_url($fotoSaatIni, PHP_URL_SCHEME)), ['http', 'https'], true)
            ) {
                $previewSrc = $fotoSaatIni;
            } elseif (
                preg_match('~^assets/img/[a-zA-Z0-9_./ -]+\.(jpg|jpeg|png|webp|gif|svg)$~iD', $fotoSaatIni)
                && !str_contains($fotoSaatIni, '..')
            ) {
                $previewSrc = '../' . $fotoSaatIni;
            }
        }
        ?>

        <?php if ($previewSrc !== ''): ?>

            <div style="margin:8px 0 12px;">
                <small class="muted" style="display:block; margin-bottom:6px;">
                    Foto saat ini:
                </small>
                <img
                    src="<?= e($previewSrc) ?>"
                    alt="<?= e($item['nama_wisata']) ?>"
                    referrerpolicy="no-referrer"
                    data-fallback="../assets/img/no-image.svg"
                    style="max-width:260px; width:100%; border-radius:10px; display:block;">
            </div>

        <?php endif; ?>

        <label for="foto">Atau URL / path foto</label>

        <input
            type="text"
            id="foto"
            name="foto"
            value="<?= e($item['foto']) ?>"
            placeholder="URL foto atau assets/img/wisata/foto.jpg"
            maxlength="255">

        <small class="muted">
            Jika Anda mengunggah file di atas, kolom ini akan terisi otomatis.
        </small>

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            rows="6"
            required><?= e($item['deskripsi']) ?></textarea>

        <button class="btn" type="submit">
            Simpan
        </button>

        <a href="wisata.php">
            Batal
        </a>

    </form>

</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>