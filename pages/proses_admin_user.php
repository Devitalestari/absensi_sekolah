<?php
// pages/proses_admin_user.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$action = $_POST['action'] ?? '';
if($action === 'add'){
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'guru';
    if(!$nama || !$username || !$password) die('Data kurang lengkap');
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username,password,nama,email,role) VALUES (?,?,?,?,?)");
    $stmt->execute([$username,$hash,$nama,$email,$role]);
    header("Location: /absensi_sekolah/pages/admin_users.php");
    exit;
}
if($action === 'edit'){
    $id = intval($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'guru';
    if(!$id || !$nama || !$username) die('Data kurang lengkap');
    if($password){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET username=?, nama=?, email=?, password=?, role=? WHERE id=?")->execute([$username,$nama,$email,$hash,$role,$id]);
    } else {
        $pdo->prepare("UPDATE users SET username=?, nama=?, email=?, role=? WHERE id=?")->execute([$username,$nama,$email,$role,$id]);
    }
    header("Location: /absensi_sekolah/pages/admin_users.php");
    exit;
}
