# Dokumentasi Analisis & Perancangan UML / ERD — Explore Karawang

> [!TIP]
> **Cara Membuka File Diagram:**
> - **File `.drawio`** adalah format XML bawaan Draw.io. Jika dibuka di text editor biasa (seperti VS Code tanpa ekstensi Draw.io), isinya akan terlihat sebagai teks XML (`<mxfile>...</mxfile>`). Untuk mengedit secara visual, buka file `.drawio` menggunakan **Draw.io Desktop** atau [app.diagrams.net](https://app.diagrams.net) (atau pasang ekstensi *Draw.io Integration* di VS Code).
> - **File `.svg`** adalah hasil gambar vektor siap pakai yang dapat langsung dibuka melalui browser, pratinjau gambar, atau disisipkan ke dokumen laporan Word/PDF.

Dokumen ini berisi hasil analisis menyeluruh terhadap source code dan database proyek **Explore Karawang (Sistem Informasi Wisata Karawang Berbasis Web)**, termasuk temuan ketidaksesuaian antara source code dan database, penjelasan seluruh diagram (standar **UML 2.5** dan **Crow's Foot**), serta referensi file source code yang mendasarinya.

---

## 1. Laporan Ketidaksesuaian Source Code dan Database

Sebelum menyajikan diagram, berikut adalah ketidaksesuaian aktual yang ditemukan antara source code PHP dengan skema database `database/schema.sql`:

1. **Tabel `password_resets` digunakan di source code, namun tidak tersedia di `database/schema.sql`**
   - **Source Code:** `classes/PasswordReset.php` (method `buatToken()`, `validasiToken()`, `resetPassword()`), `forgot_password.php`, dan `reset_password.php` melakukan query `INSERT`, `SELECT`, dan `UPDATE` terhadap tabel `password_resets` dengan kolom `id_user`, `token_hash`, `expires_at`, dan `used_at`.
   - **Database:** `database/schema.sql` hanya mendefinisikan 6 tabel (`favorit`, `kategori`, `kecamatan`, `ulasan`, `users`, `wisata`) tanpa tabel `password_resets`.
   - **Dampak pada ERD:** ERD disusun sesuai 6 tabel aktual pada `database/schema.sql`, disertai catatan inkonsistensi mengenai tabel `password_resets`.

2. **Tabel `kecamatan` dan sebagian kolom tabel `wisata` belum dikelola oleh source code**
   - **Database:** `database/schema.sql` memiliki tabel `kecamatan` (`id_kecamatan`, `kode_kecamatan`, `nama_kecamatan`) yang terhubung melalui `fk_wisata_kecamatan` ke `wisata.id_kecamatan`, serta kolom `kode_wisata`, `kode_pos`, `rating`, `jumlah_ulasan`, `latitude`, `longitude`, dan `link_maps` pada tabel `wisata`.
   - **Source Code:** Tidak terdapat class maupun halaman admin untuk mengelola `kecamatan`. Form admin `admin/form_wisata.php` serta `Wisata::tambah()` dan `Wisata::edit()` (`classes/Wisata.php`) hanya mengisi `id_kategori`, `nama_wisata`, `alamat`, `jam_operasional`, `foto`, dan `deskripsi`.
   - **Catatan Tampilan:** `detail.php` membaca kolom `link_maps`, `latitude`, dan `longitude` yang sudah ada di data dump `schema.sql`.

3. **Perbedaan sumber data rating antara halaman daftar dan halaman detail**
   - `index.php` dan `wisata.php` menampilkan rating dan jumlah ulasan dari kolom statis `wisata.rating` dan `wisata.jumlah_ulasan`.
   - `detail.php` menghitung rating rata-rata dan jumlah ulasan secara dinamis dari tabel `ulasan` melalui `Ulasan::statistik($id)`. Sementara itu, `Ulasan::tambah()`, `edit()`, `hapusMilikUser()`, dan `hapusAdmin()` tidak memperbarui kolom `wisata.rating` dan `wisata.jumlah_ulasan`.

4. **Kolom `kategori.kode_kategori` tidak dikelola di source code**
   - `database/schema.sql` memiliki kolom `kode_kategori` (`varchar(10)`, `UNIQUE`), namun `Kategori::tambah()` dan `Kategori::edit()` (`classes/Kategori.php`) serta `admin/kategori.php` hanya mengelola `nama_kategori`.

5. **Perbedaan minor validasi dan notifikasi antar file**
   - **Panjang input `email` & `password`:** `register.php` membatasi email maks 120 karakter (kolom `users.email` pada `schema.sql` bertipe `varchar(150)`) dan password 6–72 byte, sedangkan `PasswordReset::resetPassword()` & `reset_password.php` mensyaratkan password baru 8–72 byte.
   - **Panjang `nama_kategori`:** `admin/kategori.php` membatasi maks 80 karakter, sedangkan `Kategori::validasi()` dan `schema.sql` mengizinkan hingga 100 karakter.
   - **Flash message admin wisata:** `admin/form_wisata.php` menulis `$_SESSION['sukses_wisata']`, sedangkan `admin/wisata.php` hanya membaca `$_SESSION['pesan_wisata']`.
   - **Notifikasi registrasi:** `register.php` mengarahkan ke `login.php?registered=1`, namun `login.php` belum membaca parameter `registered`.
   - **Method statistik tidak terpakai:** `Wisata::hitungSemua()`, `Ulasan::hitungSemua()`, dan `User::hitungPengguna()` tersedia di masing-masing class, tetapi `admin/index.php` menggunakan hierarki `App\Statistik\Dashboard`, `StatistikWisata`, `StatistikPengguna`, dan `StatistikUlasan`.

---

## 2. Struktur Folder Diagram

```text
documentation/diagrams/
├── README.md
├── use_case/
│   ├── use_case_diagram.drawio
│   ├── use_case_diagram.svg
│   └── use_case_description.md
├── activity/
│   ├── AD-01_melihat_beranda.{drawio,svg}
│   ├── AD-02_mencari_wisata.{drawio,svg}
│   ├── AD-03_melihat_detail_wisata.{drawio,svg}
│   ├── AD-04_registrasi_akun.{drawio,svg}
│   ├── AD-05_login.{drawio,svg}
│   ├── AD-06_reset_password.{drawio,svg}
│   ├── AD-07_logout.{drawio,svg}
│   ├── AD-08_mengelola_favorit.{drawio,svg}
│   ├── AD-09_mengelola_ulasan.{drawio,svg}
│   ├── AD-10_dashboard_admin.{drawio,svg}
│   ├── AD-11_mengelola_wisata.{drawio,svg}
│   ├── AD-12_mengelola_kategori.{drawio,svg}
│   ├── AD-13_mengelola_ulasan_admin.{drawio,svg}
│   ├── AD-14_melihat_pengguna.{drawio,svg}
│   └── AD-15_verifikasi_sesi_akses.{drawio,svg}
├── sequence/
│   ├── SD-01_melihat_beranda.{drawio,svg}
│   ├── SD-02_mencari_wisata.{drawio,svg}
│   ├── SD-03_melihat_detail_wisata.{drawio,svg}
│   ├── SD-04_registrasi_akun.{drawio,svg}
│   ├── SD-05_login.{drawio,svg}
│   ├── SD-06_reset_password.{drawio,svg}
│   ├── SD-07_logout.{drawio,svg}
│   ├── SD-08_mengelola_favorit.{drawio,svg}
│   ├── SD-09_mengelola_ulasan.{drawio,svg}
│   ├── SD-10_dashboard_admin.{drawio,svg}
│   ├── SD-11_mengelola_wisata.{drawio,svg}
│   ├── SD-12_mengelola_kategori.{drawio,svg}
│   ├── SD-13_mengelola_ulasan_admin.{drawio,svg}
│   ├── SD-14_melihat_pengguna.{drawio,svg}
│   └── SD-15_verifikasi_sesi_akses.{drawio,svg}
├── class/
│   ├── class_diagram.drawio
│   └── class_diagram.svg
└── erd/
    ├── erd_crow_foot.drawio
    └── erd_crow_foot.svg
```

---

## 3. Penjelasan Setiap Diagram & Referensi Source Code

### A. Use Case Diagram & Use Case Description
- **File:** [use_case_diagram.drawio](use_case/use_case_diagram.drawio), [use_case_diagram.svg](use_case/use_case_diagram.svg), [use_case_description.md](use_case/use_case_description.md)
- **Penjelasan:** Memetakan 3 aktor utama sesuai implementasi hak akses di `inc/functions.php` dan `inc/header.php`:
  - **Guest** (`!login()`): mengakses `UC-01` s.d. `UC-06` (beranda, pencarian wisata, detail wisata, registrasi, login, reset password).
  - **User** (`login() && pengguna()`): mengakses `UC-01` s.d. `UC-03`, `UC-07` (logout), `UC-08` (favorit), dan `UC-09` (ulasan).
  - **Admin** (`login() && admin()`): mengakses `UC-01` s.d. `UC-03`, `UC-07` (logout), serta `UC-10` s.d. `UC-14` (dashboard statistik, kelola wisata, kelola kategori, kelola ulasan pengunjung, dan lihat data pengguna).
- **Relasi `<<extend>>`:**
  - `UC-06` (Reset Password) memperluas `UC-05` (Login ke Sistem) melalui tautan *Lupa Password?* di `login.php`.
  - `UC-08` (Favorit) dan `UC-09` (Ulasan) memperluas `UC-03` (Detail Wisata) pada `detail.php`.
- **Relasi `<<include>>`:**
  - `UC-07` s.d. `UC-14` selalu menyertakan `UC-15` (Verifikasi Sesi dan Hak Akses) sesuai pemanggilan `login()`, `wajib_login()`, `wajib_pengguna()`, `wajib_admin()`, dan `Security::validasiToken()`.

### B. Activity Diagram (15 Diagram: `AD-01` s.d. `AD-15`)
- **Folder:** `activity/`
- **Penjelasan:** Setiap use case memiliki satu Activity Diagram berformat swimlane yang memisahkan tanggung jawab antara **Aktor**, **Antarmuka/Endpoint PHP**, **Class/Helper**, dan **Database/Session**. Elemen UML 2.5 meliputi *initial node*, *action*, *decision/merge*, *fork/join* (pada `AD-01` dan `AD-10`), *flow final*, dan *activity final*.

### C. Sequence Diagram (15 Diagram: `SD-01` s.d. `SD-15`)
- **Folder:** `sequence/`
- **Penjelasan:** Menggambarkan urutan pesan sinkron dan balasan antar **Aktor**, **Halaman/Proses PHP**, **Class OOP aktual**, dan **Database (`mysqli`) / Session**. Menggunakan fragmen kombinasi UML 2.5 (`alt`, `opt`, `loop`) dengan guard condition sesuai percabangan pada source code.

### D. Class Diagram
- **File:** [class_diagram.drawio](class/class_diagram.drawio), [class_diagram.svg](class/class_diagram.svg)
- **Referensi Source Code:**
  - `classes/Database.php` (`Database`)
  - `inc/security.php` (`Security`)
  - `classes/User.php` (`User`)
  - `classes/PasswordReset.php` (`PasswordReset`)
  - `classes/Mailer.php` (`Mailer` → bergantung pada library eksternal `PHPMailer`)
  - `classes/Wisata.php` (`Wisata`) — memiliki relasi **Composition** (`1` ◆── `1`) dengan `LinearSearch` (`classes/LinearSearch.php`)
  - `classes/Kategori.php` (`Kategori`)
  - `classes/Favorit.php` (`Favorit`)
  - `classes/Ulasan.php` (`Ulasan`)
  - `classes/statistik/*` (Namespace `App\Statistik`):
    - `StatistikInterface` (`<<interface>>`)
    - `StatistikTrait` (`<<trait>>`)
    - `Statistik` (`<<abstract>>`, implements `StatistikInterface`, uses `StatistikTrait`)
    - `StatistikWisata`, `StatistikPengguna`, `StatistikUlasan` (Generalization / inheritance dari `Statistik`)
    - `Dashboard` — memiliki relasi **Aggregation** (`1` ◇── `0..*`) dengan `StatistikInterface`

### E. Entity Relationship Diagram (ERD)
- **File:** [erd_crow_foot.drawio](erd/erd_crow_foot.drawio), [erd_crow_foot.svg](erd/erd_crow_foot.svg)
- **Referensi Database:** `database/schema.sql` (`db_explore_karawang`)
- **Tabel dan Kardinalitas (Crow's Foot):**
  - `kategori` (`1`) ── (`0..*`) `wisata` (`fk_wisata_kategori`, `id_kategori NOT NULL`)
  - `kecamatan` (`0..1`) ── (`0..*`) `wisata` (`fk_wisata_kecamatan`, `id_kecamatan DEFAULT NULL`)
  - `wisata` (`1`) ── (`0..*`) `favorit` (`fk_favorit_wisata`, composite PK `id_user, id_wisata`)
  - `users` (`1`) ── (`0..*`) `favorit` (`fk_favorit_user`, composite PK `id_user, id_wisata`)
  - `wisata` (`1`) ── (`0..*`) `ulasan` (`fk_ulasan_wisata`, `id_wisata NOT NULL`)
  - `users` (`1`) ── (`0..*`) `ulasan` (`fk_ulasan_user`, `id_user NOT NULL`)

---

## 4. Matriks Konsistensi Antar-Diagram

| ID | Use Case | Activity Diagram | Sequence Diagram | Class Terlibat | Tabel Database |
| :--- | :--- | :--- | :--- | :--- | :--- |
| UC-01 | Melihat Beranda dan Rekomendasi Wisata | `AD-01_melihat_beranda` | `SD-01_melihat_beranda` | `Wisata`, `Kategori`, `Security`, `Database` | `wisata`, `kategori` |
| UC-02 | Mencari dan Memfilter Wisata | `AD-02_mencari_wisata` | `SD-02_mencari_wisata` | `Wisata`, `LinearSearch`, `Kategori`, `Security`, `Database` | `wisata`, `kategori` |
| UC-03 | Melihat Detail Wisata dan Ulasan | `AD-03_melihat_detail_wisata` | `SD-03_melihat_detail_wisata` | `Wisata`, `Ulasan`, `Favorit`, `Security`, `Database` | `wisata`, `kategori`, `ulasan`, `favorit`, `users` |
| UC-04 | Registrasi Akun | `AD-04_registrasi_akun` | `SD-04_registrasi_akun` | `User`, `Database` | `users` |
| UC-05 | Login ke Sistem | `AD-05_login` | `SD-05_login` | `User`, `Database` | `users` |
| UC-06 | Melakukan Reset Password | `AD-06_reset_password` | `SD-06_reset_password` | `User`, `PasswordReset`, `Mailer`, `Database` | `users` *(+ `password_resets` di code)* |
| UC-07 | Logout dari Sistem | `AD-07_logout` | `SD-07_logout` | `User`, `Security` | — *(Session)* |
| UC-08 | Mengelola Wisata Favorit | `AD-08_mengelola_favorit` | `SD-08_mengelola_favorit` | `Favorit`, `Wisata`, `Security`, `Database` | `favorit`, `wisata`, `kategori` |
| UC-09 | Mengelola Ulasan Wisata | `AD-09_mengelola_ulasan` | `SD-09_mengelola_ulasan` | `Ulasan`, `Wisata`, `Security`, `Database` | `ulasan`, `wisata` |
| UC-10 | Melihat Dashboard Statistik Admin | `AD-10_dashboard_admin` | `SD-10_dashboard_admin` | `Dashboard`, `Statistik*`, `StatistikInterface`, `StatistikTrait`, `Database` | `wisata`, `users`, `ulasan` |
| UC-11 | Mengelola Data Wisata | `AD-11_mengelola_wisata` | `SD-11_mengelola_wisata` | `Wisata`, `Kategori`, `Security`, `Database` | `wisata`, `kategori` |
| UC-12 | Mengelola Data Kategori | `AD-12_mengelola_kategori` | `SD-12_mengelola_kategori` | `Kategori`, `Database` | `kategori`, `wisata` |
| UC-13 | Mengelola Ulasan Pengunjung | `AD-13_mengelola_ulasan_admin` | `SD-13_mengelola_ulasan_admin` | `Ulasan`, `Database` | `ulasan`, `users`, `wisata` |
| UC-14 | Melihat Data Pengguna | `AD-14_melihat_pengguna` | `SD-14_melihat_pengguna` | `User`, `Database` | `users` |
| UC-15 | Verifikasi Sesi dan Hak Akses | `AD-15_verifikasi_sesi_akses` | `SD-15_verifikasi_sesi_akses` | `Security` *(+ `inc/functions.php`)* | — *(Session)* |
