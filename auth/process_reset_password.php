<?php
// auth/process_reset_password.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();

$token = $_POST['token'] ?? '';
$uid = intval($_POST['uid'] ?? 0);
$pw = $_POST['password'] ?? '';
$pw2 = $_POST['password2'] ?? '';
if(!$token || !$uid) die('Invalid request');
if($pw !== $pw2) die('Password tidak sama');

// ambil token dari riwayat
$stmt = $pdo->prepare("SELECT * FROM riwayat WHERE user_id = ? AND aksi LIKE ?");
$stmt->execute([$uid, "reset_token:%"]);
$rows = $stmt->fetchAll();
$valid = false;
foreach($rows as $r){
    $aksi = $r['aksi']; // format reset_token:token|expires
    if(strpos($aksi, 'reset_token:') === 0){
        $p = substr($aksi, strlen('reset_token:'));
        list($t, $exp) = explode('|', $p);
        if(hash_equals($t, $token) && strtotime($exp) >= time()){
            $valid = true;
            break;
        }
    }
}
if(!$valid) die('Token tidak valid atau telah kadaluarsa');

// update password
$hash = password_hash($pw, PASSWORD_DEFAULT);
$pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $uid]);

// optional: hapus semua token terkait
$pdo->prepare("DELETE FROM riwayat WHERE user_id = ? AND aksi LIKE ?")->execute([$uid, "reset_token:%"]);

echo "Password berhasil direset. <a href='/auth/login.php'>Login</a>";
