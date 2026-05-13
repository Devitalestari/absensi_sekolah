<?php
// pages/proses_hapus_jurnal.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$id = intval($_POST['id'] ?? 0);
if(!$id) die('ID invalid');

$stmt = $pdo->prepare("SELECT lampiran FROM jurnal WHERE id=?");
$stmt->execute([$id]); $row = $stmt->fetch();
if($row && $row['lampiran']){
    @unlink(__DIR__ . '/../uploads/' . $row['lampiran']);
}

$pdo->prepare("DELETE FROM jurnal WHERE id = ?")->execute([$id]);
header("Location: /absensi_sekolah/pages/jurnal.php");
exit;
