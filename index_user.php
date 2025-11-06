<?php
// index_user.php - user read-only interface (no login)
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<title>User SIPAK</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:230px;height:100vh;position:fixed;background:#0d6efd;color:white;padding-top:20px}
.sidebar a{color:white;text-decoration:none;display:block;padding:12px;margin:6px 10px;border-radius:8px}
.sidebar a:hover,.active{background:#ffffff22}
.content{margin-left:250px;padding:30px}
</style>
</head>
<body>
<div class="sidebar">
  <div class="text-center mb-3"><h4>USER SIPAK</h4></div>
  <a href="index_user.php?page=alat" class="<?=($_GET['page']??'')=='alat'?'active':''?>">📦 Data Alat</a>
  <a href="index_user.php?page=peminjam" class="<?=($_GET['page']??'')=='peminjam'?'active':''?>">👥 Data Peminjam</a>
  <a href="index_user.php?page=riwayat" class="<?=($_GET['page']??'')=='riwayat'?'active':''?>">📜 Riwayat Pengembalian</a>
  <hr style="opacity:0.3;">
  <a href="welcome.php">⬅ Kembali</a>
</div>

<div class="content">
<?php
$page = $_GET['page'] ?? 'alat';
if ($page == 'alat') include 'alat_user.php';
elseif ($page == 'peminjam') include 'peminjaman_user.php';
elseif ($page == 'riwayat') include 'riwayat_user.php';
else echo "<div class='alert alert-danger'>Halaman tidak ditemukan</div>";
?>
</div>
</body>
</html>
