<?php

// PBO - Use: mengimpor class dari namespace.
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

// PBO - Class: mendefinisikan struktur dan perilaku objek.
class Mailer
{
    // PBO - Encapsulation dan Access Modifier: membatasi akses property.
    private $config;

    // PBO - Constructor: inisialisasi objek.
    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/mail.php';
    }

    // PEMROGRAMAN WEB - Pengiriman email melalui PHPMailer.
    public function kirim($email, $nama, $subject, $pesan)
    {
        // PBO - Object: membuat instance class.
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->config['username'];
            $mail->Password = $this->config['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->config['port'];
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(
                $this->config['username'],
                $this->config['from_name']
            );

            $mail->addAddress($email, $nama);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $pesan;
            $mail->AltBody = strip_tags($pesan);

            $mail->send();

            return true;

        } catch (Exception $e) {
            error_log('Mailer Error: ' . $mail->ErrorInfo);
            return false;
        }
    }
}