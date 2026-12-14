<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Database
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $host = 'localhost';
    private $username = 'root';
    private $password = '';
    private $database = 'db_explore_karawang';
    private $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct()
    {
        try {
            $this->conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );

            if ($this->conn->connect_error) {
                throw new Exception('Koneksi gagal');
            }

            $this->conn->set_charset('utf8mb4');

        } catch (Exception $e) {
            die('Koneksi database gagal.');
        }
    }

    // PBO - Getter: mengembalikan koneksi database.
    public function getConnection()
    {
        return $this->conn;
    }
}