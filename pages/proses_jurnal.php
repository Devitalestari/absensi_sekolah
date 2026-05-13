<?php
// pages/proses_jurnal.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }
$user = $_SESSION['user'];

$kelas_id = intval($_POST['kelas_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? date('Y-m-d');
$mapel = trim($_POST['mapel'] ?? '');
$topik = trim($_POST['topik'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');
$kegiatan = trim($_POST['kegiatan'] ?? '');
$evaluasi = trim($_POST['evaluasi'] ?? '');

if(!$kelas_id || !$mapel || !$topik) die('Data kurang lengkap');

$uploadName = null;
if(!empty($_FILES['lampiran']) && $_FILES['lampiran']['error'] == 0){
    $allowed = ['pdf','jpg','jpeg','png','doc','docx'];
    $tmp = $_FILES['lampiran']['tmp_name'];
    $orig = basename($_FILES['lampiran']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    if(!in_array($ext, $allowed)) die('Format lampiran tidak diizinkan');
    $uploadName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','_', $orig);
    if(!is_dir(__DIR__ . '/../uploads')) mkdir(__DIR__ . '/../uploads', 0755, true);
    move_uploaded_file($tmp, __DIR__ . '/../uploads/' . $uploadName);
}

$stmt = $pdo->prepare("INSERT INTO jurnal (kelas_id,guru_id,tanggal,mapel,topik,tujuan,kegiatan,evaluasi,lampiran) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->execute([$kelas_id, $user['id'], $tanggal, $mapel, $topik, $tujuan, $kegiatan, $evaluasi, $uploadName]);

header("Location: /absensi_sekolah/pages/jurnal.php");
exit;
