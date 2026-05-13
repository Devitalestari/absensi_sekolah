<?php
// templates/header.php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/koneksi.php';
function e($v){ return htmlspecialchars($v, ENT_QUOTES); }
$logged = isset($_SESSION['user']);
$user = $logged ? $_SESSION['user'] : null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Absensi Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/absensi_sekolah/assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/absensi_sekolah/pages/dashboard.php">AbsensiSekolah</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if($logged): ?>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/pages/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/pages/absensi.php">Absensi</a></li>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/pages/jurnal.php">Jurnal</a></li>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/pages/riwayat.php">Riwayat</a></li>
          <?php if($user['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/pages/admin_users.php">Admin</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php if(!$logged): ?>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/auth/register.php">Register Guru</a></li>
        <?php else: ?>
          <li class="nav-item nav-link">Halo, <?= e($user['nama']); ?> (<?= e($user['role']); ?>)</li>
          <li class="nav-item"><a class="nav-link" href="/absensi_sekolah/auth/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
