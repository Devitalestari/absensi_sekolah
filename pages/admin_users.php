<?php
// pages/admin_users.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header("Location: /absensi_sekolah/auth/login.php"); exit; }

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <h4>Kelola Users (Admin)</h4>
    <a class="btn btn-success mb-3" href="/absensi_sekolah/pages/admin_add_user.php">Tambah User</a>
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nama']) ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['role'] ?></td>
            <td>
              <a class="btn btn-sm btn-primary" href="/absensi_sekolah/pages/admin_edit_user.php?id=<?= $u['id'] ?>">Edit</a>
              <form style="display:inline" method="post" action="/absensi_sekolah/pages/admin_delete_user.php" onsubmit="return confirm('Hapus user?')">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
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
