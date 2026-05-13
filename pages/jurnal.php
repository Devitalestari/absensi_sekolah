<?php
// pages/jurnal.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$kelas = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas")->fetchAll();
$jurnals = $pdo->query("SELECT j.*, k.nama_kelas, u.nama as guru FROM jurnal j LEFT JOIN kelas k ON j.kelas_id=k.id LEFT JOIN users u ON j.guru_id=u.id ORDER BY j.created_at DESC")->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <h4>Jurnal Pembelajaran</h4>
    <form action="/absensi_sekolah/pages/proses_jurnal.php" method="post" enctype="multipart/form-data" class="mb-3">
      <div class="row g-2">
        <div class="col-md-3">
          <label>Kelas</label>
          <select name="kelas_id" class="form-select" required>
            <option value="">--Pilih--</option>
            <?php foreach($kelas as $k): ?>
              <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label>Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-6">
          <label>Mapel / Topik</label>
          <input name="mapel" class="form-control" placeholder="Mapel" required>
          <input name="topik" class="form-control mt-2" placeholder="Topik" required>
        </div>
        <div class="col-12 mt-2">
          <label>Tujuan</label>
          <textarea name="tujuan" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-12 mt-2">
          <label>Kegiatan</label>
          <textarea name="kegiatan" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-12 mt-2">
          <label>Evaluasi</label>
          <textarea name="evaluasi" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-md-4 mt-2">
          <label>Lampiran (opsional)</label>
          <input type="file" name="lampiran" class="form-control">
        </div>
        <div class="col-12 mt-3">
          <button class="btn btn-primary">Simpan Jurnal</button>
        </div>
      </div>
    </form>

    <hr>
    <h5>Riwayat Jurnal</h5>
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Kelas</th><th>Tanggal</th><th>Topik</th><th>Guru</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($jurnals as $j): ?>
          <tr>
            <td><?= $j['id'] ?></td>
            <td><?= htmlspecialchars($j['nama_kelas']) ?></td>
            <td><?= $j['tanggal'] ?></td>
            <td><?= htmlspecialchars($j['topik']) ?></td>
            <td><?= htmlspecialchars($j['guru']) ?></td>
            <td>
              <?php if($j['lampiran']): ?>
                <a class="btn btn-sm btn-outline-secondary" href="/absensi_sekolah/uploads/<?= rawurlencode($j['lampiran']) ?>" target="_blank">Lampiran</a>
              <?php endif; ?>
              <form style="display:inline" method="post" action="/absensi_sekolah/pages/proses_hapus_jurnal.php" onsubmit="return confirm('Hapus jurnal?')">
                <input type="hidden" name="id" value="<?= $j['id'] ?>">
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
