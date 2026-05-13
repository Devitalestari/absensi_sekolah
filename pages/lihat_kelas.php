<?php
// pages/lihat_kelas.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$id = intval($_GET['id'] ?? 0);
if(!$id) { echo "ID kelas tidak ditemukan"; require_once __DIR__ . '/../templates/footer.php'; exit; }

$stmt = $pdo->prepare("SELECT * FROM kelas WHERE id = ?");
$stmt->execute([$id]); $kelas = $stmt->fetch();
if(!$kelas) { echo "Kelas tidak ditemukan"; require_once __DIR__ . '/../templates/footer.php'; exit; }

$stmt = $pdo->prepare("SELECT * FROM siswa WHERE kelas_id = ? ORDER BY nama");
$stmt->execute([$id]); $siswa = $stmt->fetchAll();

// ambil daftar mapel yang pernah dipakai untuk kelas ini (dari jurnal dan absensi)
$stmtMapel = $pdo->prepare(
  "SELECT mapel, MAX(tanggal) AS last_date, COUNT(*) AS cnt FROM (
    SELECT mapel, tanggal FROM jurnal WHERE kelas_id = ? AND mapel IS NOT NULL AND mapel != ''
    UNION ALL
    SELECT mapel, tanggal FROM absensi WHERE kelas_id = ? AND mapel IS NOT NULL AND mapel != ''
  ) AS t GROUP BY mapel ORDER BY mapel"
);
$stmtMapel->execute([$id, $id]);
$mapels = $stmtMapel->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <h4>Detail Kelas: <?= htmlspecialchars($kelas['nama_kelas']) ?></h4>

    <h5>Tambah Siswa</h5>
    <form id="formTambahSiswa" action="/absensi_sekolah/pages/proses_tambah_siswa.php" method="post" class="row g-2 mb-3">
      <input type="hidden" name="kelas_id" value="<?= $kelas['id'] ?>">
      <div class="col-md-3"><input name="nis" id="nis" class="form-control" placeholder="NIS"></div>
      <div class="col-md-5"><input name="nama" id="nama" class="form-control" placeholder="Nama Siswa" required></div>
      <div class="col-md-2"><button type="submit" class="btn btn-success">Tambah</button></div>
    </form>

    <table class="table table-bordered">
      <thead><tr><th>NIS</th><th>Nama</th><th>Aksi</th></tr></thead>
      <tbody id="siswaList">
        <?php foreach($siswa as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s['nis']) ?></td>
          <td><?= htmlspecialchars($s['nama']) ?></td>
          <td>
            <form style="display:inline" method="post" action="/absensi_sekolah/pages/proses_hapus_siswa.php" onsubmit="return confirm('Hapus siswa?')">
              <input type="hidden" name="id" value="<?= $s['id'] ?>">
              <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h5>Mapel Terdaftar</h5>
    <?php if(!empty($mapels)): ?>
      <div class="mb-3">
        <?php foreach($mapels as $m): ?>
          <a class="text-decoration-none" href="/absensi_sekolah/pages/kelas_mapel.php?kelas_id=<?= $kelas['id'] ?>&amp;mapel=<?= rawurlencode($m['mapel']) ?>">
            <span class="badge bg-secondary me-1">
              <?= htmlspecialchars($m['mapel']) ?>
              <small class="text-muted">(<?= $m['cnt'] ?>)</small>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="small text-muted">
        <?php foreach($mapels as $m): ?>
          <div><?= htmlspecialchars($m['mapel']) ?> — terakhir: <?= htmlspecialchars($m['last_date']) ?></div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-muted">Belum ada mapel tercatat untuk kelas ini.</p>
    <?php endif; ?>

  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
