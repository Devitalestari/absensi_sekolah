<?php
// pages/proses_tambah_siswa.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$kelas_id = intval($_POST['kelas_id'] ?? 0);
$nis = trim($_POST['nis'] ?? '');
$nama = trim($_POST['nama'] ?? '');

if(!$kelas_id || !$nama){
	if(isset($_POST['ajax'])){
		echo json_encode(['error'=>'Data kurang lengkap']);
		exit;
	}
	die('Data kurang lengkap');
}

// jika NIS diisi, cek duplikat NIS di kelas yang sama
if($nis){
	$sChk = $pdo->prepare("SELECT COUNT(*) FROM siswa WHERE kelas_id=? AND nis=?");
	$sChk->execute([$kelas_id, $nis]);
	if($sChk->fetchColumn() > 0){
		if(isset($_POST['ajax'])){ echo json_encode(['error'=>'NIS sudah terdaftar di kelas ini']); exit; }
		die('NIS sudah terdaftar di kelas ini');
	}
}

$stmt = $pdo->prepare("INSERT INTO siswa (nis,nama,kelas_id) VALUES (?,?,?)");
$stmt->execute([$nis?:null, $nama, $kelas_id]);
$newId = $pdo->lastInsertId();

if(isset($_POST['ajax'])){
	// return JSON with new student data
	echo json_encode(['success'=>true, 'siswa'=>['id'=>$newId, 'nis'=>$nis, 'nama'=>$nama]]);
	exit;
}

header("Location: /absensi_sekolah/pages/lihat_kelas.php?id=".$kelas_id);
exit;
