<?php
require_once __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json');
$kelas_id = intval($_GET['kelas_id'] ?? 0);
$nis = trim($_GET['nis'] ?? '');
if(!$kelas_id || !$nis){ echo json_encode(['exists'=>false]); exit; }
try{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM siswa WHERE kelas_id=? AND nis=?");
    $stmt->execute([$kelas_id, $nis]);
    $exists = $stmt->fetchColumn() > 0;
    echo json_encode(['exists'=>$exists]);
}catch(Exception $e){ echo json_encode(['exists'=>false]); }
