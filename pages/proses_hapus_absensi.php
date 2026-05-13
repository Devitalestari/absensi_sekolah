<?php
// pages/proses_hapus_absensi.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }
$id = intval($_POST['id'] ?? 0);
if(!$id){ die('ID invalid'); }
$pdo->prepare("DELETE FROM absensi WHERE id = ?")->execute([$id]);
header("Location: /absensi_sekolah/pages/riwayat.php");
exit;
