<?php
// pages/admin_delete_user.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$id = intval($_POST['id'] ?? 0);
if(!$id) die('ID invalid');
$pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
header("Location: /absensi_sekolah/pages/admin_users.php");
exit;
