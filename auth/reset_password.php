<?php
// auth/reset_password.php
require_once __DIR__ . '/../templates/header.php';
$token = $_GET['token'] ?? '';
$uid = intval($_GET['u'] ?? 0);
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h4>Reset Password</h4>
        <form action="/absensi_sekolah/auth/process_reset_password.php" method="post">
          <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
          <input type="hidden" name="uid" value="<?= $uid ?>">
          <div class="mb-3">
            <label>Password baru</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Ulangi password</label>
            <input type="password" name="password2" class="form-control" required>
          </div>
          <button class="btn btn-primary">Ganti Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
