<?php
// pages/admin_edit_user.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]); $u = $stmt->fetch();
if(!$u) { echo "User tidak ditemukan"; require_once __DIR__ . '/../templates/footer.php'; exit; }
?>
<div class="card">
  <div class="card-body">
    <h4>Edit User</h4>
    <form action="/absensi_sekolah/pages/proses_admin_user.php" method="post">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id" value="<?= $u['id'] ?>">
      <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" required value="<?= htmlspecialchars($u['nama']) ?>"></div>
      <div class="mb-3"><label>Username</label><input name="username" class="form-control" required value="<?= htmlspecialchars($u['username']) ?>"></div>
      <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>"></div>
      <div class="mb-3"><label>Password (kosongkan jika tidak ganti)</label><input name="password" type="password" class="form-control"></div>
      <div class="mb-3"><label>Role</label>
        <select name="role" class="form-select"><option value="guru" <?= $u['role']=='guru'?'selected':'' ?>>guru</option><option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>admin</option></select>
      </div>
      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
