<?php
// pages/kelas_detail.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$kelas_id = intval($_GET['id'] ?? 0);
if(!$kelas_id) { 
    echo "<div class='alert alert-danger'>Parameter ID kelas tidak ditemukan</div>";
    require_once __DIR__ . '/../templates/footer.php'; 
    exit; 
}

try {
    $stmt = $pdo->prepare("SELECT * FROM kelas WHERE id = ?");
    $stmt->execute([$kelas_id]);
    $kelas = $stmt->fetch();
    
    if(!$kelas) { 
        echo "<div class='alert alert-danger'>Kelas dengan ID $kelas_id tidak ditemukan di database</div>";
        require_once __DIR__ . '/../templates/footer.php'; 
        exit; 
    }
    
    // Hitung jumlah siswa
    $stmtSiswa = $pdo->prepare("SELECT COUNT(*) as jml FROM siswa WHERE kelas_id = ?");
    $stmtSiswa->execute([$kelas_id]);
    $countSiswa = $stmtSiswa->fetch();
    $jumlahSiswa = $countSiswa['jml'];
    
    // Ambil daftar mapel yang pernah dipakai
    $stmtMapel = $pdo->prepare(
        "SELECT DISTINCT mapel FROM (
            SELECT mapel FROM jurnal WHERE kelas_id = ? AND mapel IS NOT NULL AND mapel != ''
            UNION
            SELECT mapel FROM absensi WHERE kelas_id = ? AND mapel IS NOT NULL AND mapel != ''
        ) AS t ORDER BY mapel"
    );
    $stmtMapel->execute([$kelas_id, $kelas_id]);
    $mapels = $stmtMapel->fetchAll();
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Terjadi kesalahan: " . htmlspecialchars($e->getMessage()) . "</div>";
    require_once __DIR__ . '/../templates/footer.php'; 
    exit;
}
?>

<div class="container mt-4">
    <a href="/absensi_sekolah/pages/setup_kelas.php" class="btn btn-secondary mb-3">← Kembali ke Daftar Kelas</a>
    
    <div class="card">
        <div class="card-body">
            <h3><?= htmlspecialchars($kelas['nama_kelas']) ?></h3>
            
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h5>Jumlah Siswa</h5>
                            <h2><?= $jumlahSiswa ?></h2>
                            <a href="/absensi_sekolah/pages/lihat_kelas.php?id=<?= $kelas_id ?>" class="btn btn-sm btn-primary">Kelola Siswa</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h5>Mapel Terdaftar</h5>
                            <h2><?= count($mapels) ?></h2>
                            <a href="/absensi_sekolah/pages/kelas_mapel.php?kelas_id=<?= $kelas_id ?>&mapel=all" class="btn btn-sm btn-primary">Lihat Mapel</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h5>Aksi Cepat</h5>
                            <button class="btn btn-sm btn-success" onclick="window.location='/absensi_sekolah/pages/absensi.php?kelas_id=<?= $kelas_id ?>'">Absensi</button>
                            <button class="btn btn-sm btn-info" onclick="window.location='/absensi_sekolah/pages/jurnal.php?kelas_id=<?= $kelas_id ?>'">Jurnal</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if(!empty($mapels)): ?>
            <div class="mt-4">
                <h5>Daftar Mapel:</h5>
                <ul class="list-group">
                    <?php foreach($mapels as $m): ?>
                    <li class="list-group-item">
                        <a href="/absensi_sekolah/pages/kelas_mapel.php?kelas_id=<?= $kelas_id ?>&mapel=<?= rawurlencode($m['mapel']) ?>">
                            <?= htmlspecialchars($m['mapel']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
