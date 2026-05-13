<?php
// pages/admin_add_user.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header("Location: /absensi_sekolah/auth/login.php"); exit; }
?>
<div class="card">
  <div class="card-body">
    <h4>Tambah User</h4>
    <form action="/absensi_sekolah/pages/proses_admin_user.php" method="post">
      <input type="hidden" name="action" value="add">
      <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" required></div>
      <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control"></div>
      <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
      <div class="mb-3"><label>Role</label>
        <select name="role" class="form-select"><option value="guru">guru</option><option value="admin">admin</option></select>
      </div>
      <button class="btn btn-success">Tambah</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
