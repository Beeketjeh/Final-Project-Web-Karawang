<?php

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class PasswordReset
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private mysqli $conn;

    // PBO - Constructor: inisialisasi objek.
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Membuat token reset password
    // BASIS DATA - Create: menyimpan token reset password.
    public function buatToken(int $idUser): string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "INSERT INTO password_resets
            (id_user, token_hash, expires_at)
            VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))"
        );

        $stmt->bind_param("is", $idUser, $tokenHash);
        $stmt->execute();

        return $token;
    }

    // Memeriksa token reset password
    // PEMROGRAMAN WEB - Validasi token.
    public function validasiToken(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return null;
        }

        $tokenHash = hash('sha256', $token);

        // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
        $stmt = $this->conn->prepare(
            "SELECT * FROM password_resets
            WHERE token_hash = ?
            AND expires_at > NOW()
            AND used_at IS NULL"
        );

        $stmt->bind_param("s", $tokenHash);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Memperbarui password pengguna
    // BASIS DATA - Transaksi dan Update: memperbarui password dan status token.
    public function resetPassword(
        string $token,
        string $passwordBaru
    ): bool {
        if (
            strlen($passwordBaru) < 8 ||
            strlen($passwordBaru) > 72
        ) {
            return false;
        }

        $data = $this->validasiToken($token);

        if (!$data) {
            return false;
        }

        $idUser = (int)$data['id_user'];
        $tokenHash = hash('sha256', $token);

        $passwordHash = password_hash(
            $passwordBaru,
            PASSWORD_DEFAULT
        );

        $this->conn->begin_transaction();

        try {

            // Mengunci data pengguna
            // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
            $stmt = $this->conn->prepare(
                "SELECT id_user FROM users
                WHERE id_user = ?
                FOR UPDATE"
            );

            $stmt->bind_param("i", $idUser);
            $stmt->execute();

            if (!$stmt->get_result()->fetch_assoc()) {
                throw new RuntimeException(
                    'Pengguna tidak ditemukan.'
                );
            }

            // Memastikan token masih berlaku
            // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
            $stmt = $this->conn->prepare(
                "UPDATE password_resets
                SET used_at = NOW()
                WHERE token_hash = ?
                AND id_user = ?
                AND used_at IS NULL
                AND expires_at > NOW()"
            );

            $stmt->bind_param("si", $tokenHash, $idUser);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                throw new RuntimeException(
                    'Token tidak berlaku.'
                );
            }

            // Mengubah password
            // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
            $stmt = $this->conn->prepare(
                "UPDATE users
                SET password = ?
                WHERE id_user = ?"
            );

            $stmt->bind_param(
                "si",
                $passwordHash,
                $idUser
            );

            $stmt->execute();

            // Menonaktifkan seluruh token lama
            // BASIS DATA - Prepared Statement: menyiapkan query berparameter.
            $stmt = $this->conn->prepare(
                "UPDATE password_resets
                SET used_at = NOW()
                WHERE id_user = ?
                AND used_at IS NULL"
            );

            $stmt->bind_param("i", $idUser);
            $stmt->execute();

            $this->conn->commit();

            return true;
        } catch (Throwable $e) {

            $this->conn->rollback();

            return false;
        }
    }
}
