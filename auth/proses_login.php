<?php
// auth/proses_login.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if(!$username || !$password) {
    die('Lengkapi data login.');
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if(!$user || !password_verify($password, $user['password'])) {
    die('Username atau password salah.');
}

unset($user['password']);
$_SESSION['user'] = $user;

header("Location: /absensi_sekolah/pages/dashboard.php");
exit;
