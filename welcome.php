<?php
// welcome.php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<title>SIPAK | Selamat Datang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {background: linear-gradient(to right,#007bff,#00b4ff);height:100vh;display:flex;justify-content:center;align-items:center;font-family:'Segoe UI',sans-serif;}
  .card-box{width:420px;background:#fff;border-radius:15px;padding:30px;box-shadow:0 4px 15px rgba(0,0,0,0.2);text-align:center;}
  .btn-main{padding:12px;font-size:18px;border-radius:10px;margin-bottom:10px;}
</style>
</head>
<body>
  <div class="card-box">
    <h2 class="text-primary fw-bold mb-3">🔵 SIPAK</h2>
    <p class="text-muted">Sistem Informasi Peminjaman Alat Kampus</p>
    <a href="login_admin.php" class="btn btn-primary w-100 btn-main">Masuk Admin</a>
    <a href="index_user.php" class="btn btn-success w-100 btn-main">Masuk User</a>
  </div>
</body>
</html>
