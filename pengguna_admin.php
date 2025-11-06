<?php
// pengguna_admin.php - tambah & tampil pengguna (admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_user'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'user';
    $nama = $_POST['nama_lengkap'] ?? '';
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (username,password,role,nama_lengkap) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "ssss", $username, $hash, $role, $nama);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Pengguna dibuat');location.href='index_admin.php?page=pengguna';</script>"; exit;
}
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // jangan hapus akun yang sedang login
    if ($id == ($_SESSION['user_id'] ?? 0)) {
        echo "<script>alert('Tidak dapat menghapus akun yang sedang digunakan');location.href='index_admin.php?page=pengguna';</script>"; exit;
    }
    $stmt = mysqli_prepare($koneksi, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Pengguna dihapus');location.href='index_admin.php?page=pengguna';</script>"; exit;
}
?>
<div class="card p-4 card-dashboard">
  <div class="d-flex justify-content-between mb-3">
    <h3 class="text-primary mb-0">👥 Pengguna</h3>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser">+ Tambah Pengguna</button>
  </div>

  <table class="table table-bordered">
    <thead class="table-primary text-center"><tr><th>No</th><th>Nama Lengkap</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php
    $res = mysqli_query($koneksi, "SELECT id,username,role,nama_lengkap FROM users ORDER BY id DESC");
    $no=1;
    while ($r = mysqli_fetch_assoc($res)) {
        echo "<tr>
         <td class='text-center'>$no</td>
         <td>".htmlspecialchars($r['nama_lengkap'])."</td>
         <td>".htmlspecialchars($r['username'])."</td>
         <td class='text-center'>".htmlspecialchars($r['role'])."</td>
         <td class='text-center'>";
        echo "<a href='index_admin.php?page=pengguna&hapus={$r['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Hapus pengguna?')\">Hapus</a>";
        echo "</td></tr>";
        $no++;
    }
    ?>
    </tbody>
  </table>
</div>

<!-- Modal tambah user -->
<div class="modal fade" id="modalTambahUser" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <label>Nama Lengkap</label>
          <input name="nama_lengkap" class="form-control mb-2">
          <label>Username</label>
          <input name="username" class="form-control mb-2" required>
          <label>Password</label>
          <input name="password" type="password" class="form-control mb-2" required>
          <label>Role</label>
          <select name="role" class="form-select mb-2"><option value="admin">admin</option><option value="user" selected>user</option></select>
        </div>
        <div class="modal-footer"><button name="tambah_user" class="btn btn-primary">Simpan</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button></div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
