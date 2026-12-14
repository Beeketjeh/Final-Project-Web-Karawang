# Use Case Description — Sistem Informasi Wisata Explore Karawang

Dokumen ini berisi spesifikasi rinci untuk seluruh 15 Use Case yang teridentifikasi pada **Use Case Diagram** aplikasi web **Explore Karawang**, disusun berdasarkan implementasi aktual pada source code dan database `db_explore_karawang`.

---

## UC-01: Melihat Beranda dan Rekomendasi Wisata

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-01 / Melihat Beranda dan Rekomendasi Wisata |
| **Aktor** | Guest, User, Admin |
| **Referensi Source Code** | `index.php`, `classes/Wisata.php` (`rekomendasi()`), `classes/Kategori.php` (`tampilSemua()`), `inc/header.php`, `inc/footer.php` |
| **Precondition** | Aktor membuka aplikasi melalui browser dan koneksi database berhasil (`config/koneksi.php`). |
| **Postcondition** | Sistem menampilkan halaman beranda beserta kolom pencarian cepat, daftar kategori wisata, dan maksimal 6 destinasi rekomendasi wisata. |

**Main Flow:**
1. Aktor mengakses halaman beranda (`index.php`).
2. Sistem memanggil `Wisata::rekomendasi()` untuk mengambil maksimal 6 destinasi wisata yang diurutkan berdasarkan `rating` tertinggi, `jumlah_ulasan` terbanyak, dan `id_wisata` terbaru.
3. Sistem memanggil `Kategori::tampilSemua()` untuk mengambil seluruh kategori wisata yang diurutkan berdasarkan `nama_kategori` secara menaik (`ASC`).
4. Sistem menampilkan header sesuai status login (`inc/header.php`), hero section dengan form pencarian ke `wisata.php`, daftar kategori wisata, serta kartu rekomendasi wisata (foto/fallback `no-image.svg`, nama kategori, nama wisata, alamat, rating, jumlah ulasan, dan tombol *Lihat Detail*).

**Alternative Flow:**
- **A1 (Wisata belum memiliki rating/ulasan):** Pada kartu wisata, sistem menampilkan teks *"Belum ada rating"*.
- **A2 (Aktor mengisi pencarian atau memilih kategori):** Aktor diarahkan ke `wisata.php` (UC-02) dengan parameter `cari` atau `kategori`.
- **A3 (Aktor mengklik foto/tombol detail wisata):** Aktor diarahkan ke `detail.php?id=...` (UC-03).

**Exception Flow:**
- **E1 (Koneksi database gagal):** `Database::__construct()` menghentikan eksekusi dengan pesan *"Koneksi database gagal."*

---

## UC-02: Mencari dan Memfilter Wisata

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-02 / Mencari dan Memfilter Wisata |
| **Aktor** | Guest, User, Admin |
| **Referensi Source Code** | `wisata.php`, `classes/Wisata.php` (`cari()`, `getJumlahPemeriksaan()`, `getWaktuEksekusi()`), `classes/LinearSearch.php` (`cari()`), `classes/Kategori.php` (`tampilSemua()`), `inc/security.php` (`Security::teks()`, `Security::integer()`) |
| **Precondition** | Aktor mengakses `wisata.php` baik melalui menu navigasi, form pencarian di beranda, maupun tautan kategori. |
| **Postcondition** | Sistem menampilkan daftar destinasi wisata yang sesuai dengan kata kunci dan/atau kategori, serta metrik pencarian algoritma Linear Search apabila filter aktif. |

**Main Flow:**
1. Aktor membuka `wisata.php` dengan atau tanpa parameter query `cari` dan `kategori`.
2. Sistem membersihkan parameter input menggunakan `Security::teks($_GET['cari'])` dan `Security::integer($_GET['kategori'])`.
3. Sistem memanggil `Wisata::cari($cari, $kid)` yang mengambil seluruh data wisata (`ORDER BY w.nama_wisata ASC`) dari MySQL lalu meneruskannya ke `LinearSearch::cari($data, $cari, $kid)`.
4. `LinearSearch::cari()` memeriksa setiap elemen array secara sekuensial ($O(n)$) terhadap kecocokan `nama_wisata` / `alamat` (`mb_stripos`) dan `id_kategori`, sekaligus mencatat `$jumlahPemeriksaan` dan `$waktuEksekusi` (ms).
5. Sistem memanggil `Kategori::tampilSemua()` untuk mengisi dropdown filter kategori.
6. Sistem menampilkan jumlah hasil ditemukan, daftar kartu wisata hasil pencarian, serta panel `<details>` *Informasi pencarian* (jika `$cari !== ''` atau `$kid > 0`).

**Alternative Flow:**
- **A1 (Parameter kategori tidak valid / negatif):** Sistem menetapkan nilai default `$kid = 0` (*Semua Kategori*).
- **A2 (Data tidak ditemukan):** Jika `$jumlah === 0`, sistem menampilkan pesan *"Destinasi wisata tidak ditemukan."*
- **A3 (Reset pencarian):** Aktor mengklik tautan *"Reset pencarian"* untuk kembali ke `wisata.php` tanpa parameter.

**Exception Flow:**
- **E1 (Koneksi database gagal):** Eksekusi berhenti pada `Database::__construct()`.

---

## UC-03: Melihat Detail Wisata dan Ulasan

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-03 / Melihat Detail Wisata dan Ulasan |
| **Aktor** | Guest, User, Admin |
| **Referensi Source Code** | `detail.php`, `classes/Wisata.php` (`tampilById()`), `classes/Ulasan.php` (`tampilByWisata()`, `statistik()`, `tampilMilikUser()`), `classes/Favorit.php` (`sudahFavorit()`) |
| **Precondition** | Aktor memilih salah satu destinasi wisata menuju `detail.php?id={id_wisata}`. |
| **Postcondition** | Sistem menampilkan informasi lengkap destinasi, tautan lokasi Google Maps, statistik rating, daftar ulasan pengunjung, serta opsi favorit/ulasan sesuai peran aktor. |

**Main Flow:**
1. Aktor mengakses `detail.php?id={id_wisata}`.
2. Sistem memanggil `Wisata::tampilById($id)` untuk mengambil data destinasi beserta nama kategorinya.
3. Sistem memanggil `Ulasan::tampilByWisata($id)` dan `Ulasan::statistik($id)` untuk mengambil daftar ulasan dan rata-rata rating.
4. Sistem memvalidasi `link_maps` atau membentuk URL Google Maps dari `latitude` dan `longitude` jika `link_maps` kosong.
5. Sistem menampilkan foto, kategori, nama wisata, rata-rata rating, alamat, tombol *Lihat Lokasi*, jam operasional, deskripsi, dan daftar ulasan pengunjung.

**Alternative Flow:**
- **A1 (Aktor belum login / Guest):** Sistem menampilkan tautan *"Masuk untuk memberi ulasan atau menyimpan favorit."*
- **A2 (Aktor login sebagai User):** Sistem memeriksa `Favorit::sudahFavorit($uid, $id)`, menampilkan tombol *Simpan Favorit* atau *Tersimpan di Favorit* (UC-08), form tambah ulasan, serta menu titik tiga (*Edit* / *Hapus*) pada ulasan milik User tersebut (UC-09). Jika parameter `edit_ulasan` ada, sistem memanggil `Ulasan::tampilMilikUser($editId, $uid, $id)` dan menampilkan form edit.
- **A3 (Belum ada ulasan):** Sistem menampilkan *"Belum ada rating dan ulasan."* dan *"Belum ada ulasan untuk wisata ini."*
- **A4 (Link Maps tidak tersedia/tidak valid):** Sistem menampilkan *"Lokasi Google Maps belum tersedia."*

**Exception Flow:**
- **E1 (ID wisata tidak ditemukan / tidak valid):** Jika `!$w`, sistem menghentikan eksekusi dengan pesan *"Data wisata tidak ditemukan."*

---

## UC-04: Registrasi Akun

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-04 / Registrasi Akun |
| **Aktor** | Guest |
| **Referensi Source Code** | `register.php`, `classes/User.php` (`emailTerdaftar()`, `cariEmail()`, `register()`) |
| **Precondition** | Guest mengakses halaman `register.php`. |
| **Postcondition** | Akun pengguna baru tersimpan di tabel `users` dengan `role = 'pengguna'` dan password ter-hash (`PASSWORD_DEFAULT`), kemudian Guest dialihkan ke `login.php?registered=1`. |

**Main Flow:**
1. Guest membuka `register.php`. Sistem membuat token CSRF `$_SESSION['csrf_register']` dan menampilkan form registrasi (`nama`, `email`, `password`).
2. Guest mengisi form dan menekan tombol *Daftar* (`POST`).
3. Sistem memvalidasi token CSRF dengan `hash_equals()`, serta memeriksa aturan input: `nama` wajib diisi (maks 100 karakter), `email` valid (maks 120 karakter), dan `password` panjang 6–72 byte.
4. Sistem memanggil `User::emailTerdaftar($email)` untuk memastikan email belum digunakan.
5. Sistem memanggil `User::register($nama, $email, $pw)` untuk menyimpan akun baru dengan `role = 'pengguna'` dan password ter-hash.
6. Sistem menghapus token CSRF sesi dan mengalihkan ke `login.php?registered=1`.

**Alternative Flow:**
- **A1 (Validasi form gagal):** Sistem menampilkan pesan error *"Periksa data. Password harus 6-72 byte."*
- **A2 (Email sudah terdaftar):** Sistem menampilkan pesan error *"Email sudah digunakan."*

**Exception Flow:**
- **E1 (Token CSRF tidak valid):** Sistem menampilkan *"Permintaan tidak valid."*
- **E2 (Duplicate entry SQL code 1062 / error database):** Sistem menangkap `mysqli_sql_exception`, menampilkan *"Email sudah digunakan."* (kode 1062) atau *"Registrasi gagal."* serta mencatat log error.

---

## UC-05: Login ke Sistem

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-05 / Login ke Sistem |
| **Aktor** | Guest |
| **Referensi Source Code** | `login.php`, `classes/User.php` (`login()`, `cariEmail()`, `buatSession()`) |
| **Precondition** | Aktor memiliki akun terdaftar di tabel `users` dan mengakses `login.php`. |
| **Postcondition** | Session login terbentuk (`$_SESSION['user']`) dengan regenerasi session ID, dan aktor dialihkan ke `admin/index.php` (jika `role = 'admin'`) atau `index.php` (jika `role = 'pengguna'`). |

**Main Flow:**
1. Guest membuka `login.php`. Sistem membuat token CSRF `$_SESSION['csrf_login']` dan menampilkan form login (`email`, `password`), tautan *Lupa Password?* (UC-06), dan tautan *Daftar* (UC-04).
2. Guest mengisi email dan password lalu menekan tombol *Masuk* (`POST`).
3. Sistem memvalidasi token CSRF, format email (`FILTER_VALIDATE_EMAIL`), dan password tidak kosong.
4. Sistem memanggil `User::login($email, $pw)` yang mengambil data user lewat `User::cariEmail($email)` dan memverifikasi password dengan `password_verify()`.
5. Sistem memanggil `User::buatSession($u)` (`session_regenerate_id(true)` dan menyimpan `id_user`, `nama`, `email`, `role` ke `$_SESSION['user']`), lalu menghapus `$_SESSION['csrf_login']`.
6. Sistem mengalihkan aktor sesuai role (`admin/index.php` untuk admin, `index.php` untuk pengguna).

**Alternative Flow:**
- **A1 (Notifikasi sukses reset password):** Jika `$_SESSION['reset_success']` atau `$_GET['reset'] === 'success'` ada, sistem menampilkan banner bahwa password berhasil diperbarui.
- **A2 (Aktor memilih Lupa Password):** Aktor mengklik tautan *Lupa Password?* menuju `forgot_password.php` (UC-06).
- **A3 (Email atau password salah):** Sistem menampilkan pesan *"Email atau password salah."*

**Exception Flow:**
- **E1 (Token CSRF tidak valid):** Sistem menampilkan *"Permintaan tidak valid."*
- **E2 (Format email/password tidak valid):** Sistem menampilkan *"Email atau password tidak valid."*

---

## UC-06: Melakukan Reset Password

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-06 / Melakukan Reset Password |
| **Aktor** | Guest |
| **Referensi Source Code** | `forgot_password.php`, `reset_password.php`, `classes/User.php` (`cariEmail()`), `classes/PasswordReset.php` (`buatToken()`, `validasiToken()`, `resetPassword()`), `classes/Mailer.php` (`kirim()`), `config/app.php`, `config/mail.php` |
| **Precondition** | Aktor berada di halaman `forgot_password.php` (atau melalui tautan *Lupa Password?* di `login.php`) dan mengetahui email akun yang terdaftar. |
| **Postcondition** | Password akun diperbarui di tabel `users`, seluruh token reset milik user ditandai terpakai (`used_at = NOW()`), dan aktor dialihkan ke `login.php`. |

**Main Flow:**
1. *(Tahap Permintaan — `forgot_password.php`)* Guest memasukkan email dan menekan *Kirim*.
2. Sistem memvalidasi token CSRF (`csrf_forgot`), format email, serta rate limit 60 detik (`$_SESSION['last_reset_request']`).
3. Sistem mencari pengguna melalui `User::cariEmail($email)`.
4. Jika pengguna ditemukan, sistem memanggil `PasswordReset::buatToken($idUser)` (menghasilkan token 64-hex, menyimpan hash SHA-256 ke `password_resets` dengan masa berlaku 30 menit) dan mengirim email berisi tautan `reset_password.php?token=...` via `Mailer::kirim()`.
5. Sistem menampilkan pesan konfirmasi generik agar memeriksa email/folder Spam.
6. *(Tahap Pengaturan Ulang — `reset_password.php`)* Guest membuka tautan reset dari email. Sistem memanggil `PasswordReset::validasiToken($token)` untuk memastikan token berformat 64-hex, belum digunakan (`used_at IS NULL`), dan belum kedaluwarsa (`expires_at > NOW()`).
7. Guest mengisi `password` baru (8–72 byte) dan `konfirmasi`, lalu menekan *Simpan Password Baru*.
8. Sistem memvalidasi CSRF (`csrf_reset`), kesesuaian password & konfirmasi, lalu memanggil `PasswordReset::resetPassword($token, $password)` yang menjalankan transaksi database (`FOR UPDATE`, menandai token terpakai, meng-update hash password pada `users`, dan menonaktifkan token lama lainnya).
9. Sistem menyimpan `$_SESSION['reset_success']` dan melakukan redirect 303 ke `login.php`.

**Alternative Flow:**
- **A1 (Email tidak ditemukan):** Sistem tidak mengirim email, namun tetap menampilkan pesan sukses generik untuk mencegah enumerasi akun.
- **A2 (Rate limit < 60 detik):** Sistem menampilkan *"Silakan tunggu 60 detik sebelum mencoba kembali."*
- **A3 (Konfirmasi password tidak cocok / < 8 karakter):** Sistem menampilkan pesan error validasi pada `reset_password.php`.

**Exception Flow:**
- **E1 (Token tidak valid, sudah digunakan, atau kedaluwarsa):** `reset_password.php` menampilkan pesan error dan tombol *Minta Link Baru* menuju `forgot_password.php`.
- **E2 (Gagal mengirim email SMTP / error transaksi DB):** `Mailer::kirim()` atau `PasswordReset::resetPassword()` mencatat error log / melakukan `rollback()` dan mengembalikan status `false`. *(Catatan: tabel `password_resets` belum tercantum di `database/schema.sql`, lihat laporan inkonsistensi).*

---

## UC-07: Logout dari Sistem

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-07 / Logout dari Sistem |
| **Aktor** | User, Admin |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Referensi Source Code** | `logout.php`, `inc/header.php`, `inc/security.php` (`wajibPost()`, `validasiToken()`), `inc/functions.php` (`login()`), `classes/User.php` (`logout()`) |
| **Precondition** | Aktor telah login (`login() === true`) dan menekan tombol *Keluar* pada header. |
| **Postcondition** | Data session dan cookie session dihapus (`session_destroy()`), dan aktor dialihkan ke `index.php`. |

**Main Flow:**
1. Aktor menekan tombol *Keluar* pada form POST di `inc/header.php` menuju `logout.php`.
2. Sistem memanggil `Security::wajibPost()` untuk memastikan metode request adalah POST.
3. Sistem memanggil `login()` dan `Security::validasiToken('csrf_logout', $_POST['csrf'])`.
4. Sistem memanggil `User::logout()` untuk mengosongkan `$_SESSION`, menghapus cookie session jika aktif, dan memanggil `session_destroy()`.
5. Sistem mengalihkan aktor ke `index.php`.

**Alternative Flow:**
- **A1 (Aktor belum login):** Jika `!login()`, sistem langsung mengalihkan ke `index.php`.

**Exception Flow:**
- **E1 (Metode bukan POST):** `Security::wajibPost()` mengembalikan HTTP 405 dan menghentikan eksekusi.
- **E2 (Token CSRF tidak valid):** Sistem mengembalikan HTTP 403 dengan pesan *"Permintaan logout tidak valid."*

---

## UC-08: Mengelola Wisata Favorit

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-08 / Mengelola Wisata Favorit |
| **Aktor** | User |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Extends** | `<<extend>>` UC-03: Melihat Detail Wisata dan Ulasan |
| **Referensi Source Code** | `favorit.php`, `proses/favorit.php`, `proses/hapus_favorit.php`, `detail.php`, `classes/Favorit.php` (`tampilByUser()`, `hitungByUser()`, `sudahFavorit()`, `tambah()`, `hapus()`), `classes/Wisata.php` (`tampilById()`) |
| **Precondition** | Aktor telah login dengan `role = 'pengguna'`. |
| **Postcondition** | Daftar favorit ditampilkan, atau data pasangan `(id_user, id_wisata)` berhasil ditambahkan/dihapus dari tabel `favorit` disertai notifikasi sesi. |

**Main Flow:**
1. **Lihat Daftar Favorit (`favorit.php`):** User membuka menu *Favorit*. Sistem memanggil `wajib_login()` dan memastikan bukan admin, lalu memanggil `Favorit::tampilByUser($uid)` dan `Favorit::hitungByUser($uid)` untuk menampilkan daftar kartu wisata favorit.
2. **Tambah Favorit (`proses/favorit.php`):** Dari halaman detail wisata (`detail.php`), User menekan tombol *Simpan Favorit* (POST). Sistem memvalidasi akses pengguna (`wajib_pengguna()`), metode POST, CSRF `csrf_favorit`, dan keberadaan wisata (`Wisata::tampilById($wid)`), lalu memanggil `Favorit::tambah($uid, $wid)`, menyimpan notifikasi sukses, dan mengarahkan kembali ke `detail.php?id=$wid`.
3. **Hapus Favorit (`proses/hapus_favorit.php`):** Dari `detail.php` (*Tersimpan di Favorit*) atau `favorit.php` (*Hapus*), User mengirimkan POST. Sistem memvalidasi akses pengguna, POST, CSRF, lalu memanggil `Favorit::hapus($uid, $wid)`, menyimpan notifikasi sesi, dan mengarahkan kembali ke `detail.php?id=$wid` (jika `asal === 'detail'`) atau `favorit.php`.

**Alternative Flow:**
- **A1 (Belum ada wisata favorit):** Pada `favorit.php`, jika `$jumlah === 0`, sistem menampilkan tampilan kosong dengan tombol *Cari Wisata*.
- **A2 (Admin mengakses `favorit.php`):** Sistem mengalihkan Admin ke `admin/index.php`.

**Exception Flow:**
- **E1 (ID wisata tidak valid / tidak ditemukan):** `proses/favorit.php` mengalihkan ke `../wisata.php`; `proses/hapus_favorit.php` mengalihkan ke `../favorit.php`.
- **E2 (Akses ditolak / CSRF invalid / non-pengguna):** `wajib_pengguna()` atau validasi CSRF menghentikan eksekusi (redirect `login.php` atau HTTP 403).
- **E3 (Kesalahan SQL):** Sistem menangkap `mysqli_sql_exception`, mencatat log, dan menyimpan pesan error di session.

---

## UC-09: Mengelola Ulasan Wisata

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-09 / Mengelola Ulasan Wisata |
| **Aktor** | User |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Extends** | `<<extend>>` UC-03: Melihat Detail Wisata dan Ulasan |
| **Referensi Source Code** | `detail.php`, `proses/ulasan.php`, `classes/Ulasan.php` (`tambah()`, `edit()`, `hapusMilikUser()`, `tampilMilikUser()`, `validasi()`), `classes/Wisata.php` (`tampilById()`) |
| **Precondition** | Aktor telah login sebagai `pengguna` dan berada pada halaman `detail.php?id={id_wisata}`. |
| **Postcondition** | Ulasan berhasil ditambahkan, diubah, atau dihapus pada tabel `ulasan`, notifikasi disimpan di session, dan halaman diarahkan kembali ke `detail.php?id=$wid#ulasan`. |

**Main Flow:**
1. User mengakses bagian ulasan pada `detail.php` dan memilih aksi:
   - **Tambah (`aksi=tambah`):** Mengisi rating (1–5) dan komentar, lalu menekan *Kirim Ulasan*.
   - **Edit (`aksi=edit`):** Memilih menu titik tiga → *Edit* (`?edit_ulasan=...`), mengubah rating/komentar, lalu menekan *Simpan Perubahan*.
   - **Hapus (`aksi=hapus`):** Memilih menu titik tiga → *Hapus* dan mengonfirmasi dialog browser.
2. Sistem pada `proses/ulasan.php` memanggil `wajib_pengguna('../login.php')`, `Security::wajibPost()`, dan `Security::validasiToken('csrf_ulasan', ...)`.
3. Sistem memvalidasi `id_wisata` menggunakan `Wisata::tampilById($wid)`.
4. Berdasarkan nilai `$aksi`:
   - `tambah`: memanggil `Ulasan::tambah($uid, $wid, $rating, $komentar)` (validasi rating 1–5 & komentar 1–2000 karakter).
   - `edit`: memanggil `Ulasan::edit($id, $uid, $wid, $rating, $komentar)` (memverifikasi kepemilikan via `tampilMilikUser()`).
   - `hapus`: memanggil `Ulasan::hapusMilikUser($id, $uid, $wid)`.
5. Sistem menyimpan `$_SESSION['pesan_ulasan']` dan `$_SESSION['status_ulasan']`, lalu mengarahkan ke `../detail.php?id=$wid#ulasan`.

**Alternative Flow:**
- **A1 (Input rating/komentar tidak valid atau ulasan bukan milik user):** Method mengembalikan `false` dan sistem menyimpan pesan error ke `$_SESSION['pesan_ulasan']`.

**Exception Flow:**
- **E1 (ID wisata tidak valid / tidak ditemukan):** Dialihkan ke `../wisata.php`.
- **E2 (Aksi tidak valid / ID ulasan tidak valid / exception database):** Sistem menangkap error, menyimpan pesan kegagalan di session, lalu redirect ke `detail.php`.

---

## UC-10: Melihat Dashboard Statistik Admin

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-10 / Melihat Dashboard Statistik Admin |
| **Aktor** | Admin |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Referensi Source Code** | `admin/index.php`, `classes/statistik/Dashboard.php`, `classes/statistik/StatistikInterface.php`, `classes/statistik/Statistik.php`, `classes/statistik/StatistikTrait.php`, `classes/statistik/StatistikWisata.php`, `classes/statistik/StatistikPengguna.php`, `classes/statistik/StatistikUlasan.php` |
| **Precondition** | Aktor telah login dengan `role = 'admin'`. |
| **Postcondition** | Sistem menampilkan kartu statistik jumlah total wisata, pengguna (`role = 'pengguna'`), dan ulasan beserta tautan navigasi halaman admin. |

**Main Flow:**
1. Admin mengakses `admin/index.php`.
2. Sistem memanggil `wajib_admin()`.
3. Sistem membuat objek `Dashboard` dan mendaftarkan `StatistikWisata($conn)`, `StatistikPengguna($conn)`, dan `StatistikUlasan($conn)` melalui `Dashboard::tambahStatistik()`.
4. Sistem memanggil `Dashboard::tampilkan()` yang melakukan iterasi pada setiap `StatistikInterface` untuk mengambil `getLabel()` dan `hitung()` (menggunakan `StatistikTrait::hitungData()`).
5. Sistem menampilkan kartu statistik dan menu tautan ke `wisata.php`, `kategori.php`, `ulasan.php`, dan `pengguna.php`.

**Alternative Flow:**
- Tidak ada (selain redirect/403 dari `wajib_admin()` pada UC-15).

**Exception Flow:**
- **E1 (Bukan admin atau belum login):** `wajib_admin()` mengalihkan ke `../login.php` atau menghentikan dengan HTTP 403.

---

## UC-11: Mengelola Data Wisata

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-11 / Mengelola Data Wisata |
| **Aktor** | Admin |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Referensi Source Code** | `admin/wisata.php`, `admin/form_wisata.php`, `classes/Wisata.php` (`tampilSemua()`, `tampilById()`, `tambah()`, `edit()`, `hapus()`, `validasi()`), `classes/Kategori.php` (`tampilSemua()`, `tampilById()`) |
| **Precondition** | Aktor telah login dengan `role = 'admin'`. |
| **Postcondition** | Daftar wisata ditampilkan, atau data wisata pada tabel `wisata` berhasil ditambah, diperbarui, atau dihapus. |

**Main Flow:**
1. **Lihat Daftar (`admin/wisata.php`):** Sistem memanggil `wajib_admin()` dan `Wisata::tampilSemua()` untuk menampilkan tabel daftar wisata beserta tombol *Tambah Wisata*, *Edit*, dan *Hapus*.
2. **Tambah Wisata (`admin/form_wisata.php`):** Admin menekan *+ Tambah Wisata*, mengisi form (`nama_wisata`, `id_kategori`, `alamat`, `jam_operasional`, `foto`, `deskripsi`), dan menekan *Simpan* (POST). Sistem memvalidasi CSRF, input form, keberadaan kategori (`Kategori::tampilById($kid)`), lalu memanggil `Wisata::tambah(...)`. Jika berhasil, dialihkan ke `admin/wisata.php`.
3. **Edit Wisata (`admin/form_wisata.php?id={id}`):** Sistem memuat data melalui `Wisata::tampilById($id)` dan daftar kategori (`Kategori::tampilSemua()`). Setelah submit POST dan validasi, sistem memanggil `Wisata::edit($id, ...)` lalu mengalihkan ke `admin/wisata.php`.
4. **Hapus Wisata (`admin/wisata.php`):** Admin menekan *Hapus* dan mengonfirmasi dialog. Sistem memvalidasi CSRF `csrf_hapus_wisata` dan memanggil `Wisata::hapus($id)`, menyimpan `$_SESSION['pesan_wisata']`, lalu redirect ke `admin/wisata.php`.

**Alternative Flow:**
- **A1 (Data wisata kosong):** Pada `admin/wisata.php`, sistem menampilkan baris *"Belum ada data wisata."*
- **A2 (Validasi form gagal / format URL atau path foto salah):** `form_wisata.php` mempertahankan input yang diisi dan menampilkan pesan error.

**Exception Flow:**
- **E1 (ID tidak valid / wisata tidak ditemukan):** `form_wisata.php` menghentikan eksekusi dengan pesan error.
- **E2 (CSRF invalid / `mysqli_sql_exception`):** Sistem mengembalikan HTTP 403 atau menampilkan pesan kesalahan database.

---

## UC-12: Mengelola Data Kategori

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-12 / Mengelola Data Kategori |
| **Aktor** | Admin |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Referensi Source Code** | `admin/kategori.php`, `classes/Kategori.php` (`tampilSemua()`, `tampilById()`, `tambah()`, `edit()`, `sedangDigunakan()`, `hapus()`, `validasi()`) |
| **Precondition** | Aktor telah login dengan `role = 'admin'`. |
| **Postcondition** | Daftar kategori ditampilkan, atau data kategori pada tabel `kategori` berhasil ditambah, diubah, atau dihapus (jika tidak digunakan oleh wisata). |

**Main Flow:**
1. Admin membuka `admin/kategori.php`. Sistem memanggil `wajib_admin()` dan `Kategori::tampilSemua()`.
2. **Tambah / Edit (`aksi=simpan`):** Admin mengisi `nama` (atau mengklik *Edit* pada baris kategori sehingga form terisi oleh `Kategori::tampilById($id)`), lalu menekan *Tambah* / *Simpan Perubahan* (POST). Sistem memvalidasi CSRF dan panjang `nama` (1–80 karakter), memanggil `Kategori::tambah($nama)` atau `Kategori::edit($id, $nama)`, lalu redirect ke `admin/kategori.php`.
3. **Hapus (`aksi=hapus`):** Admin menekan *Hapus* dan mengonfirmasi. Sistem memeriksa `Kategori::sedangDigunakan($id)`. Jika tidak digunakan, sistem memanggil `Kategori::hapus($id)` dan redirect ke `admin/kategori.php`.

**Alternative Flow:**
- **A1 (Kategori masih digunakan oleh wisata):** `Kategori::sedangDigunakan($id)` mengembalikan `true` dan sistem menampilkan pesan *"Kategori tidak dapat dihapus karena masih digunakan oleh data wisata."*
- **A2 (Nama kategori kosong / > 80 karakter):** Sistem menampilkan *"Nama kategori tidak valid."*

**Exception Flow:**
- **E1 (Nama kategori duplikat - SQL code 1062):** Sistem menampilkan *"Nama kategori sudah tersedia."*
- **E2 (Foreign key constraint - SQL code 1451):** Sistem menampilkan *"Kategori masih digunakan oleh data wisata."*
- **E3 (CSRF invalid):** Eksekusi dihentikan dengan pesan *"Permintaan tidak valid."*

---

## UC-13: Mengelola Ulasan Pengunjung

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-13 / Mengelola Ulasan Pengunjung |
| **Aktor** | Admin |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Referensi Source Code** | `admin/ulasan.php`, `classes/Ulasan.php` (`tampilSemua()`, `hapusAdmin()`) |
| **Precondition** | Aktor telah login dengan `role = 'admin'`. |
| **Postcondition** | Daftar seluruh ulasan pengunjung ditampilkan, atau ulasan terpilih berhasil dihapus oleh Admin dari tabel `ulasan`. |

**Main Flow:**
1. Admin membuka `admin/ulasan.php`. Sistem memanggil `wajib_admin()` dan `Ulasan::tampilSemua()` untuk menampilkan tabel seluruh ulasan (nama pengguna, nama wisata, rating, komentar, tanggal).
2. Jika Admin ingin menghapus ulasan, Admin menekan *Hapus* pada baris ulasan dan mengonfirmasi dialog (`POST`).
3. Sistem memvalidasi CSRF `csrf_admin_ulasan` dan memanggil `Ulasan::hapusAdmin($id)`.
4. Jika berhasil, sistem mengalihkan ke `admin/ulasan.php?hapus=1` dan menampilkan pesan *"Ulasan berhasil dihapus."*

**Alternative Flow:**
- **A1 (Belum ada ulasan):** Sistem menampilkan *"Belum ada data ulasan."*
- **A2 (Ulasan tidak ditemukan saat dihapus):** Sistem menampilkan pesan *"Ulasan tidak ditemukan."*

**Exception Flow:**
- **E1 (CSRF invalid / `mysqli_sql_exception`):** Sistem menghentikan eksekusi atau menampilkan *"Gagal menghapus ulasan."*

---

## UC-14: Melihat Data Pengguna

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-14 / Melihat Data Pengguna |
| **Aktor** | Admin |
| **Included Use Case** | `<<include>>` UC-15: Verifikasi Sesi dan Hak Akses |
| **Referensi Source Code** | `admin/pengguna.php`, `classes/User.php` (`tampilSemua()`) |
| **Precondition** | Aktor telah login dengan `role = 'admin'`. |
| **Postcondition** | Sistem menampilkan tabel seluruh akun terdaftar pada tabel `users` (tanpa kolom password) diurutkan berdasarkan `created_at DESC`. |

**Main Flow:**
1. Admin mengakses `admin/pengguna.php`.
2. Sistem memanggil `wajib_admin()`.
3. Sistem memanggil `User::tampilSemua()` untuk mengambil `id_user`, `nama`, `email`, `role`, dan `created_at`.
4. Sistem merender tabel daftar pengguna pada halaman `admin/pengguna.php`.

**Alternative Flow:**
- Tidak ada fitur tambah/edit/hapus pengguna pada halaman admin (read-only).

**Exception Flow:**
- **E1 (Bukan admin atau belum login):** `wajib_admin()` mengalihkan ke `../login.php` atau mengembalikan HTTP 403.

---

## UC-15: Verifikasi Sesi dan Hak Akses

| Komponen | Keterangan |
| :--- | :--- |
| **ID / Nama** | UC-15 / Verifikasi Sesi dan Hak Akses |
| **Aktor** | *(Included Supporting Use Case)* — dipanggil oleh UC-07 s.d. UC-14 |
| **Referensi Source Code** | `inc/functions.php` (`login()`, `admin()`, `pengguna()`, `wajib_login()`, `wajib_admin()`, `wajib_pengguna()`), `inc/security.php` (`Security::mulaiSession()`, `Security::headerKeamanan()`, `Security::wajibPost()`, `Security::token()`, `Security::validasiToken()`) |
| **Precondition** | Halaman atau endpoint terproteksi diakses oleh aktor. |
| **Postcondition** | Session aman aktif, header keamanan HTTP terkirim, serta status autentikasi, role pengguna, metode HTTP, dan token CSRF terverifikasi. |

**Main Flow:**
1. Ketika `inc/functions.php` dimuat, sistem memanggil `Security::mulaiSession()` (mengatur cookie `httponly`, `samesite=Lax`, `strict_mode`) dan `Security::headerKeamanan()`.
2. Sistem memeriksa status login melalui `login()` (memvalidasi keberadaan `$_SESSION['user']`, `id_user > 0`, dan `role` bernilai `'admin'` atau `'pengguna'`).
3. Untuk halaman khusus pengguna (`wajib_pengguna()`), sistem memastikan `login()` dan `pengguna()` bernilai `true`; untuk halaman khusus admin (`wajib_admin()`), sistem memastikan `login()` dan `admin()` bernilai `true`.
4. Untuk aksi pengubahan data (POST), sistem memeriksa metode POST (`Security::wajibPost()`) dan mencocokkan token CSRF (`Security::validasiToken()` / `hash_equals()`).

**Alternative Flow:**
- **A1 (Belum login):** `wajib_login()`, `wajib_pengguna()`, atau `wajib_admin()` mengalihkan aktor ke halaman `login.php` (atau `../login.php`).

**Exception Flow:**
- **E1 (Role tidak sesuai):** `wajib_pengguna()` atau `wajib_admin()` mengembalikan HTTP 403 dan menghentikan eksekusi.
- **E2 (Metode bukan POST / CSRF tidak valid):** Sistem mengembalikan HTTP 405 atau HTTP 403 dan menghentikan eksekusi.
