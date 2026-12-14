<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class User
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Mencari pengguna berdasarkan email
    // BASIS DATA - Read: mencari akun berdasarkan email.
    public function cariEmail($email)
    {
        $s = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $s->bind_param('s', $email);
        $s->execute();

        return $s->get_result()->fetch_assoc();
    }

    // Memeriksa email yang sudah terdaftar
    // PEMROGRAMAN WEB - Validasi: memeriksa email terdaftar.
    public function emailTerdaftar($email)
    {
        return $this->cariEmail($email) !== null;
    }

    // Registrasi pengguna
    // BASIS DATA - Create: menyimpan akun baru; PEMROGRAMAN WEB - hashing password.
    public function register($nama, $email, $password)
    {
        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $s = $this->conn->prepare(
            "INSERT INTO users
             (nama, email, password, role)
             VALUES (?, ?, ?, 'pengguna')"
        );

        $s->bind_param(
            'sss',
            $nama,
            $email,
            $hash
        );

        return $s->execute();
    }

    // Login pengguna
    // PEMROGRAMAN WEB - Autentikasi: memeriksa kredensial akun.
    public function login($email, $password)
    {
        $u = $this->cariEmail($email);

        if ($u && password_verify(
            $password,
            $u['password']
        )) {
            return [
                'id_user' => $u['id_user'],
                'nama' => $u['nama'],
                'email' => $u['email'],
                'role' => $u['role']
            ];
        }

        return false;
    }

    // Membuat session login
    // PEMROGRAMAN WEB - Session: menyimpan identitas pengguna.
    public function buatSession($user)
    {
        session_regenerate_id(true);

        $_SESSION['user'] = $user;
    }

    // Menghapus session login
    // PBO - Static Method; PEMROGRAMAN WEB - Session: mengakhiri sesi pengguna.
    public static function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    // Menampilkan seluruh pengguna
    // BASIS DATA - Read: mengambil daftar data.
    public function tampilSemua()
    {
        return $this->conn->query(
            "SELECT id_user, nama, email,
                    role, created_at
             FROM users
             ORDER BY created_at DESC"
        );
    }

    // Menghitung jumlah pengguna biasa
    // BASIS DATA - Agregasi COUNT: menghitung pengguna.
    public function hitungPengguna()
    {
        $data = $this->conn->query(
            "SELECT COUNT(*) AS jumlah
             FROM users
             WHERE role = 'pengguna'"
        );

        return (int)$data->fetch_assoc()['jumlah'];
    }
}
