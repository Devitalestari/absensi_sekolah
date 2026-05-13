<?php
// pages/kelas_mapel.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$kelas_id = intval($_GET['kelas_id'] ?? 0);
$mapel = trim($_GET['mapel'] ?? '');
if(!$kelas_id || $mapel === ''){
    echo "Data tidak lengkap"; require_once __DIR__ . '/../templates/footer.php'; exit;
}

// get kelas info
$stmt = $pdo->prepare("SELECT * FROM kelas WHERE id = ?");
$stmt->execute([$kelas_id]);
$kelas = $stmt->fetch();
if(!$kelas){ echo "Kelas tidak ditemukan"; require_once __DIR__ . '/../templates/footer.php'; exit; }

// get jurnal entries
$stmt = $pdo->prepare("SELECT j.*, u.nama as guru FROM jurnal j LEFT JOIN users u ON j.guru_id=u.id WHERE j.kelas_id = ? AND j.mapel = ? ORDER BY j.tanggal DESC, j.created_at DESC");
$stmt->execute([$kelas_id, $mapel]);
$jurnals = $stmt->fetchAll();

// get absensi entries
$stmt = $pdo->prepare("SELECT a.*, s.nama as siswa FROM absensi a LEFT JOIN siswa s ON a.siswa_id=s.id WHERE a.kelas_id = ? AND a.mapel = ? ORDER BY a.tanggal DESC, a.dibuat_pada DESC");
$stmt->execute([$kelas_id, $mapel]);
$absensi = $stmt->fetchAll();

?>
<div class="card">
  <div class="card-body">
    <h4>Mapel: <?= htmlspecialchars($mapel) ?> — Kelas: <?= htmlspecialchars($kelas['nama_kelas']) ?></h4>
    <a href="/absensi_sekolah/pages/lihat_kelas.php?id=<?= $kelas_id ?>" class="btn btn-sm btn-secondary mb-3">Kembali</a>

    <h5>Jurnal (<?= count($jurnals) ?>)</h5>
    <?php if(count($jurnals)): ?>
      <table class="table table-striped">
        <thead><tr><th>#</th><th>Tanggal</th><th>Topik</th><th>Guru</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach($jurnals as $j): ?>
            <tr>
              <td><?= $j['id'] ?></td>
              <td><?= htmlspecialchars($j['tanggal']) ?></td>
              <td><?= htmlspecialchars($j['topik']) ?></td>
              <td><?= htmlspecialchars($j['guru']) ?></td>
              <td>
                <?php if($j['lampiran']): ?>
                  <a class="btn btn-sm btn-outline-secondary" href="/absensi_sekolah/uploads/<?= rawurlencode($j['lampiran']) ?>" target="_blank">Lampiran</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">Belum ada jurnal untuk mapel ini.</p>
    <?php endif; ?>

    <hr>
    <h5>Absensi (<?= count($absensi) ?>)</h5>
    <?php if(count($absensi)): ?>
      <table class="table table-sm">
        <thead><tr><th>#</th><th>Tanggal</th><th>Siswa</th><th>Status</th><th>Keterangan</th></tr></thead>
        <tbody>
          <?php foreach($absensi as $a): ?>
            <tr>
              <td><?= $a['id'] ?></td>
              <td><?= htmlspecialchars($a['tanggal']) ?></td>
              <td><?= htmlspecialchars($a['siswa']) ?></td>
              <td><?= htmlspecialchars($a['status']) ?></td>
              <td><?= htmlspecialchars($a['keterangan']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">Belum ada absensi untuk mapel ini.</p>
    <?php endif; ?>

  </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
