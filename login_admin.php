<?php
// login_admin.php
session_start();
include "koneksi.php";

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: index_admin.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password, nama_lengkap FROM users WHERE username = ? AND role = 'admin' LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $user_db, $password_hash, $nama_lengkap);
    if (mysqli_stmt_fetch($stmt)) {
        if (password_verify($password, $password_hash)) {
            // sukses
            $_SESSION['username'] = $user_db;
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $_SESSION['role'] = 'admin';
            mysqli_stmt_close($stmt);
            header("Location: index_admin.php");
            exit;
        }
    }
    mysqli_stmt_close($stmt);
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Login Admin - SIPAK</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:linear-gradient(to right,#007bff,#00b4ff);height:100vh;display:flex;justify-content:center;align-items:center} .box{width:380px;background:#fff;padding:25px;border-radius:10px}</style>
</head>
<body>
<div class="box">
  <h4 class="text-primary text-center mb-3">Login Admin</h4>
  <?php if ($error): ?>
    <div class="alert alert-danger py-2"><?=htmlspecialchars($error)?></div>
  <?php endif; ?>
  <form method="post">
    <label>Username</label>
    <input name="username" class="form-control mb-2" required>
    <label>Password</label>
    <input type="password" name="password" class="form-control mb-3" required>
    <button name="login" class="btn btn-primary w-100">Masuk</button>
  </form>
  <a href="welcome.php" class="btn btn-light w-100 mt-3">Kembali</a>
</div>
</body>
</html>
