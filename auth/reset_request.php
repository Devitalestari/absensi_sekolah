<?php
// auth/reset_request.php
require_once __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h4>Reset Password</h4>
        <form action="/absensi_sekolah/auth/process_reset_request.php" method="post">
          <div class="mb-3">
            <label>Email atau Username</label>
            <input name="ident" class="form-control" required>
          </div>
          <button class="btn btn-primary">Kirim Link Reset</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
