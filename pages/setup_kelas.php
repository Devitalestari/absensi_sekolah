<?php
// pages/setup_kelas.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$kelas = $pdo->query("SELECT * FROM kelas ORDER BY id DESC")->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <h4>Kelola Kelas</h4>
    <form action="/absensi_sekolah/pages/proses_setup_kelas.php" method="post" class="mb-3">
      <div class="row g-2">
        <div class="col-md-6"><input name="nama_kelas" class="form-control" placeholder="Nama Kelas (contoh: 10 IPA 1)" required></div>
        <div class="col-md-2"><button class="btn btn-success">Buat Kelas</button></div>
      </div>
    </form>

    <table class="table table-striped">
      <thead><tr><th>#</th><th>Nama Kelas</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($kelas as $k): ?>
        <tr>
          <td><?= $k['id'] ?></td>
          <td><?= htmlspecialchars($k['nama_kelas']) ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="/absensi_sekolah/pages/kelas_detail.php?id=<?= $k['id'] ?>">Lihat</a>
            <form style="display:inline" method="post" action="/absensi_sekolah/pages/proses_hapus_kelas.php" onsubmit="return confirm('Hapus kelas?')">
              <input type="hidden" name="id" value="<?= $k['id'] ?>">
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
