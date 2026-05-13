<?php
require_once __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h4>Register Guru</h4>

        <form action="proses_register.php" method="POST">

          <div class="mb-3">
            <label>Nama lengkap</label>
            <input name="nama" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Username</label>
            <input name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email (opsional)</label>
            <input type="email" name="email" class="form-control">
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button class="btn btn-primary" type="submit">Daftar</button>

        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
