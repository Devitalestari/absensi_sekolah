<?php
// pages/riwayat.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$abs = $pdo->query("SELECT a.*, s.nama as siswa, k.nama_kelas FROM absensi a JOIN siswa s ON a.siswa_id=s.id JOIN kelas k ON a.kelas_id=k.id ORDER BY a.dibuat_pada DESC LIMIT 200")->fetchAll();
$jurnals = $pdo->query("SELECT j.*, k.nama_kelas FROM jurnal j JOIN kelas k ON j.kelas_id=k.id ORDER BY j.created_at DESC LIMIT 200")->fetchAll();
// ambil daftar kelas untuk opsi export
$kelasList = $pdo->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas")->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <h4>Riwayat Absensi</h4>
    <table class="table table-sm">
      <thead><tr><th>#</th><th>Waktu</th><th>Kelas</th><th>Mapel</th><th>Siswa</th><th>Status</th><th>Keterangan</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($abs as $a): ?>
          <tr>
            <td><?= $a['id'] ?></td>
            <td><?= $a['dibuat_pada'] ?></td>
            <td><?= htmlspecialchars($a['nama_kelas']) ?></td>
            <td><?= htmlspecialchars($a['mapel']) ?></td>
            <td><?= htmlspecialchars($a['siswa']) ?></td>
            <td><?= $a['status'] ?></td>
            <td><?= htmlspecialchars($a['keterangan']) ?></td>
            <td>
              <form style="display:inline" method="post" action="/absensi_sekolah/pages/proses_hapus_absensi.php" onsubmit="return confirm('Hapus record ini?')">
                <input type="hidden" name="id" value="<?= $a['id'] ?>">
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="mt-3 mb-3">
      <form class="row g-2" action="/absensi_sekolah/pages/export_absensi_pdf.php" method="get" target="_blank">
        <div class="col-auto">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-auto">
          <label class="form-label">Kelas (opsional)</label>
          <select name="kelas_id" class="form-select">
            <option value="">Semua Kelas</option>
            <?php foreach($kelasList as $k): ?>
              <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-auto align-self-end">
          <button class="btn btn-primary">Export Absensi ke PDF</button>
        </div>
      </form>
    </div>

    <hr>
    <h4>Riwayat Jurnal</h4>
    <table class="table table-sm">
      <thead><tr><th>#</th><th>Tanggal</th><th>Kelas</th><th>Topik</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($jurnals as $j): ?>
          <tr>
            <td><?= $j['id'] ?></td>
            <td><?= $j['tanggal'] ?></td>
            <td><?= htmlspecialchars($j['nama_kelas']) ?></td>
            <td><?= htmlspecialchars($j['topik']) ?></td>
            <td>
              <?php if($j['lampiran']): ?>
                <a class="btn btn-sm btn-outline-secondary" href="/absensi_sekolah/uploads/<?= rawurlencode($j['lampiran']) ?>" target="_blank">Lampiran</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="mt-3">
      <a class="btn btn-outline-primary" href="/absensi_sekolah/pages/export_jurnal_pdf.php" target="_blank">Export Jurnal ke PDF</a>
      <a class="btn btn-outline-secondary" href="#" onclick="window.print()">Cetak Halaman</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
