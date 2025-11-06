<?php
// index_admin.php - dashboard admin & router sederhana
session_start();
include "koneksi.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit;
}
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<title>Admin SIPAK</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{font-family:Segoe UI, sans-serif;background:#f7f9fc}
  .sidebar{width:230px;height:100vh;position:fixed;background:#0d6efd;color:#fff;padding-top:20px}
  .sidebar a{color:#fff;text-decoration:none;display:block;padding:12px 18px;margin:6px;border-radius:8px}
  .sidebar a:hover,.active{background:#ffffff22}
  .content{margin-left:250px;padding:30px}
  .card-dashboard{border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.06)}
</style>
</head>
<body>
<div class="sidebar">
  <div class="text-center mb-3"><h4 class="fw-bold">🔵 SIPAK</h4><small>Sistem Peminjaman Alat</small></div>
  <a href="index_admin.php?page=dashboard" class="<?= $page=='dashboard' ? 'active' : '' ?>">🏠 Dashboard</a>
  <a href="index_admin.php?page=alat" class="<?= $page=='alat' ? 'active' : '' ?>">🧰 Data Alat</a>
  <a href="index_admin.php?page=peminjaman" class="<?= $page=='peminjaman' ? 'active' : '' ?>">📦 Peminjaman</a>
  <a href="index_admin.php?page=pengguna" class="<?= $page=='pengguna' ? 'active' : '' ?>">👥 Pengguna</a>
  <a href="index_admin.php?page=riwayat" class="<?= $page=='riwayat'?'active':'' ?>">📜 Riwayat Pengembalian</a>
  <hr style="color:#fff9;"/>
  <a href="logout.php" onclick="return confirm('Yakin ingin keluar?')">🚪 Logout</a>
</div>

<nav class="navbar navbar-light bg-white" style="margin-left:250px;box-shadow:0 2px 6px rgba(0,0,0,0.06)">
  <div class="container-fluid">
    <span class="navbar-brand ms-3 text-primary">Dashboard SIPAK</span>
    <div class="me-3">👤 <?=htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username'])?></div>
  </div>
</nav>

<div class="content mt-4">
<?php
switch ($page) {
  case 'alat': include 'alat_admin.php'; break;
  case 'peminjaman': include 'peminjaman_admin.php'; break;
  case 'pengguna': include 'pengguna_admin.php'; break;
  case 'riwayat': include 'riwayat_admin.php'; break;
  default:
    // dashboard summary
    $jml_alat = mysqli_fetch_row(mysqli_query($koneksi,"SELECT COUNT(*) FROM alat"))[0] ?? 0;
    $jml_pinjam = mysqli_fetch_row(mysqli_query($koneksi,"SELECT COUNT(*) FROM peminjaman"))[0] ?? 0;
    $jml_pengguna = mysqli_fetch_row(mysqli_query($koneksi,"SELECT COUNT(*) FROM users"))[0] ?? 0;
    ?>
    <div class="row g-4">
      <div class="col-md-4"><div class="card p-3 card-dashboard text-center"><h5 class="text-primary">🧰 Total Alat</h5><h2><?=$jml_alat?></h2></div></div>
      <div class="col-md-4"><div class="card p-3 card-dashboard text-center"><h5 class="text-success">📦 Total Peminjaman</h5><h2><?=$jml_pinjam?></h2></div></div>
      <div class="col-md-4"><div class="card p-3 card-dashboard text-center"><h5 class="text-warning">👥 Total Pengguna</h5><h2><?=$jml_pengguna?></h2></div></div>
    </div>
    <?php
    break;
}
?>
</div>
</body>
</html>
