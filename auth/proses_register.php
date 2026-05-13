<?php
// auth/proses_register.php
require_once __DIR__ . '/../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST') exit('Invalid');

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if(!$nama || !$username || !$password){
    die('Lengkapi data');
}

// cek username
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if($stmt->fetch()){
    die('Username sudah terpakai');
}

// insert
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    "INSERT INTO users (username, password, nama, email, role) 
     VALUES (?, ?, ?, ?, 'guru')"
);
$stmt->execute([$username, $hash, $nama, $email]);

header("Location: /absensi_sekolah/auth/login.php");
exit;
