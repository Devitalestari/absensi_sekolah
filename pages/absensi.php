<?php
// pages/absensi.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$kelas = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas")->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <h4>Absensi - Buat Pertemuan</h4>
    <form id="formPer" class="row g-2 mb-3">
      <div class="col-md-4">
        <label>Kelas</label>
        <div class="input-group">
          <select id="kelas_id" name="kelas_id" class="form-select" required>
            <option value="">-- Pilih Kelas --</option>
            <?php foreach($kelas as $k): ?>
              <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-outline-secondary" id="btnTambahKelas" type="button" title="Tambah Kelas Baru">+</button>
          <button class="btn btn-outline-secondary" id="btnTambahSiswa" type="button" title="Tambah Siswa Baru">👤</button>
        </div>
      </div>
      <div class="col-md-3">
        <label>Mapel</label>
        <input id="mapel" name="mapel" class="form-control" placeholder="Contoh: Matematika" required>
      </div>
      <div class="col-md-2">
        <label>Jam ke</label>
        <input id="nomor" name="nomor" type="number" class="form-control" min="1" value="1" required>
      </div>
      <div class="col-md-3">
        <label>Tanggal</label>
        <input id="tanggal" name="tanggal" type="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="col-12 mt-2">
        <button id="buatPertemuan" class="btn btn-primary">Buat & Isi Absensi</button>
      </div>
    </form>

    <div id="daftarSiswaArea" style="display:none">
      <h5>Daftar Siswa</h5>
      <form id="formAbsensi">
        <input type="hidden" name="pertemuan_id" id="pertemuan_id">
        <table class="table table-bordered" id="tabelSiswa">
          <thead><tr><th>#</th><th>Nama</th><th>Status</th><th>Keterangan</th></tr></thead>
          <tbody id="tBody"></tbody>
        </table>
        <button class="btn btn-success" id="simpanAbsensi">Simpan Absensi</button>
      </form>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
