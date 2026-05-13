<?php
// pages/proses_setup_kelas.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$nama_kelas = trim($_POST['nama_kelas'] ?? '');
if(!$nama_kelas){
	if(isset($_POST['ajax'])){
		echo json_encode(['error'=>'Nama kelas kosong']);
		exit;
	}
	die('Nama kelas kosong');
}
   
try{
	$stmt = $pdo->prepare("INSERT INTO kelas (nama_kelas) VALUES (?)");
	$stmt->execute([$nama_kelas]);
	$newId = $pdo->lastInsertId();

	if(isset($_POST['ajax'])){
		echo json_encode(['success'=>true, 'id'=>$newId, 'nama_kelas'=>$nama_kelas]);
		exit;
	}

	header("Location: /absensi_sekolah/pages/setup_kelas.php");
	exit;
} catch (PDOException $e){
	if(isset($_POST['ajax'])){
		$msg = $e->getMessage();
		// simplify common duplicate entry message
		if(strpos($msg, 'Duplicate') !== false) $msg = 'Nama kelas sudah ada';
		echo json_encode(['error'=>$msg]);
		exit;
	}
	// rethrow or show error
	die('Error: ' . $e->getMessage());
}
