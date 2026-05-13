<?php
// pages/proses_absensi.php
require_once __DIR__ . '/../config/koneksi.php';
session_start();
if(!isset($_SESSION['user'])) { http_response_code(403); echo 'Unauthorized'; exit; }
$user = $_SESSION['user'];

$action = $_POST['action'] ?? '';

if($action === 'buat_pertemuan'){
    $kelas_id = intval($_POST['kelas_id'] ?? 0);
    $mapel = trim($_POST['mapel'] ?? '');
    $nomor = intval($_POST['nomor'] ?? 1);
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');

    if(!$kelas_id || !$mapel) { echo json_encode(['error'=>'Lengkapi data']); exit; }

    // cek apakah pertemuan (kelas+mapel+jam_ke+tanggal) sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM absensi WHERE kelas_id=? AND mapel=? AND jam_ke=? AND tanggal=?");
    $stmt->execute([$kelas_id,$mapel,$nomor,$tanggal]);
    if($stmt->fetchColumn() > 0){
        echo json_encode(['error'=>'Pertemuan ini telah diisikan sebelumnya.']); exit;
    }

    // ambil daftar siswa
    $stmt = $pdo->prepare("SELECT id,nama FROM siswa WHERE kelas_id=? ORDER BY id ASC");
    $stmt->execute([$kelas_id]);
    $siswa = $stmt->fetchAll();

    // buat pertemuan- sementara tidak simpan entitas terpisah; kita simpan langsung absensi
    // kembalikan siswa dan biarkan AJAX kirim data untuk disimpan
    echo json_encode(['success'=>true, 'siswa'=>$siswa]);
    exit;
}

if($action === 'simpan_absensi'){
    $kelas_id = intval($_POST['kelas_id'] ?? 0);
    $mapel = trim($_POST['mapel'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $jam_ke = intval($_POST['jam_ke'] ?? 1);
    $dataRaw = $_POST['data'] ?? null;
    if(!$mapel || !$dataRaw) { echo json_encode(['error'=>'Data lengkap belum tersedia']); exit; }

    $data = json_decode($dataRaw, true);
    if(!is_array($data)){ echo json_encode(['error'=>'Format data salah']); exit; }

    $stmtIns = $pdo->prepare("INSERT INTO absensi (siswa_id, kelas_id, mapel, tanggal, jam_ke, status, keterangan, dibuat_oleh) VALUES (?,?,?,?,?,?,?,?)");
    foreach($data as $sId => $info){
        $sId = intval($sId);
        $status = in_array($info['status'], ['Hadir','Sakit','Izin','Alpa']) ? $info['status'] : 'Alpa';
        $ket = trim($info['keterangan'] ?? '');
        // jika status Sakit/Izin/Alpa dan keterangan kosong, gunakan nama siswa sebagai keterangan
        if(in_array($status, ['Sakit','Izin','Alpa']) && $ket === ''){
            try{
                $stmtN = $pdo->prepare("SELECT nama FROM siswa WHERE id = ?");
                $stmtN->execute([$sId]);
                $namaS = $stmtN->fetchColumn();
                if($namaS) $ket = $namaS;
            } catch(Exception $e){
                // fallback: biarkan keterangan kosong
            }
        }
        $stmtIns->execute([$sId, $kelas_id, $mapel, $tanggal, $jam_ke, $status, $ket, $user['id']]);
    }

    echo json_encode(['success'=>true]);
    exit;
}

if($action === 'edit_absensi'){
    $abs_id = intval($_POST['abs_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    if(!$abs_id) { echo json_encode(['error'=>'ID invalid']); exit; }
    $stmt = $pdo->prepare("UPDATE absensi SET status=?, keterangan=?, dibuat_pada=NOW() WHERE id=?");
    $stmt->execute([$status, $keterangan, $abs_id]);
    echo json_encode(['success'=>true]);
    exit;
}

echo json_encode(['error'=>'Action tidak dikenali']);
exit;
