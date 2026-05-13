<?php
// auth/process_reset_request.php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/mail.php';
session_start();

$ident = trim($_POST['ident'] ?? '');
if(!$ident) die('Isi email atau username');

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
$stmt->execute([$ident, $ident]);
$user = $stmt->fetch();
if(!$user) die('User tidak ditemukan');

// buat token reset
$token = bin2hex(random_bytes(16));
$expires = date('Y-m-d H:i:s', time() + 3600); // 1 jam

// simpan token sementara di table riwayat (atau buat table password_resets)
$pdo->prepare("INSERT INTO riwayat (user_id, aksi) VALUES (?,?)")->execute([$user['id'], "reset_token:$token|$expires"]);

// kirim email (PHPMailer)
// jika ingin kirim benar, install phpmailer via composer
$mailConf = require __DIR__ . '/../config/mail.php';
$resetLink = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . "/auth/reset_password.php?token=$token&u=" . $user['id'];

// jika smtp belum dikonfigurasi, tampilkan link langsung agar bisa diuji lokal
if(empty($mailConf['host']) || $mailConf['host'] == 'smtp.example.com'){
    echo "Link reset (untuk testing lokal): <a href=\"$resetLink\">$resetLink</a>";
    exit;
}

// kirim email via PHPMailer
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = $mailConf['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $mailConf['username'];
    $mail->Password = $mailConf['password'];
    $mail->SMTPSecure = $mailConf['smtp_secure'] ?? 'tls';
    $mail->Port = $mailConf['port'];

    $mail->setFrom($mailConf['from_email'], $mailConf['from_name']);
    $mail->addAddress($user['email'], $user['nama']);
    $mail->isHTML(true);
    $mail->Subject = 'Reset password AbsensiSekolah';
    $mail->Body = "Klik link ini untuk reset password: <a href=\"$resetLink\">$resetLink</a> (berlaku 1 jam)";

    $mail->send();
    echo "Email reset telah dikirim ke " . htmlspecialchars($user['email']);
} catch (Exception $e) {
    echo "Gagal kirim email: " . $mail->ErrorInfo . "<br>Link reset: <a href=\"$resetLink\">$resetLink</a>";
}
