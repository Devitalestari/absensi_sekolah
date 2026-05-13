<?php
// pages/dashboard.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }
$user = $_SESSION['user'];

$totalKelas = $pdo->query("SELECT COUNT(*) FROM kelas")->fetchColumn();
$totalSiswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$absToday = $pdo->prepare("SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE()");
$absToday->execute();
$absTodayCnt = $absToday->fetchColumn();
?>
<div class="row">
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h5>Total Kelas</h5><h2><?= $totalKelas ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h5>Total Siswa</h5><h2><?= $totalSiswa ?></h2>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h5>Absensi Hari Ini</h5><h2><?= $absTodayCnt ?></h2>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
