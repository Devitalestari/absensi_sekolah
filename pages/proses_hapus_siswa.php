<?php
// pages/proses_hapus_siswa.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$id = intval($_POST['id'] ?? 0);
if(!$id) die('ID invalid');

$stmt = $pdo->prepare("SELECT kelas_id FROM siswa WHERE id=?");
$stmt->execute([$id]); $r = $stmt->fetch();
$kelas_id = $r ? $r['kelas_id'] : null;

$pdo->prepare("DELETE FROM siswa WHERE id = ?")->execute([$id]);

header("Location: /absensi_sekolah/pages/lihat_kelas.php?id=".$kelas_id);
exit;
