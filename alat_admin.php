<?php
// alat_admin.php - list & add & delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_alat'])) {
    $nama = $_POST['nama_alat']; $kategori = $_POST['kategori']; $kondisi = $_POST['kondisi']; $jumlah = (int)$_POST['jumlah'];
    $stmt = mysqli_prepare($koneksi, "INSERT INTO alat (nama_alat,kategori,kondisi,jumlah) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $kategori, $kondisi, $jumlah);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Alat ditambahkan');location.href='index_admin.php?page=alat';</script>"; exit;
}
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // simple delete
    $stmt = mysqli_prepare($koneksi, "DELETE FROM alat WHERE id_alat = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Alat dihapus');location.href='index_admin.php?page=alat';</script>"; exit;
}
?>
<div class="card p-4 card-dashboard">
  <div class="d-flex justify-content-between mb-3">
    <h3 class="text-primary mb-0">🧰 Data Alat</h3>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAlat">+ Tambah Alat</button>
  </div>
  <table class="table table-bordered table-hover">
    <thead class="table-primary text-center"><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Kondisi</th><th>Jumlah</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php
    $res = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY id_alat DESC");
    $no=1;
    while ($r = mysqli_fetch_assoc($res)) {
        echo "<tr>
          <td class='text-center'>$no</td>
          <td>".htmlspecialchars($r['nama_alat'])."</td>
          <td>".htmlspecialchars($r['kategori'])."</td>
          <td>".htmlspecialchars($r['kondisi'])."</td>
          <td class='text-center'>".(int)$r['jumlah']."</td>
          <td class='text-center'>
            <a href='index_admin.php?page=alat&hapus={$r['id_alat']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Hapus alat ini?')\">Hapus</a>
          </td>
        </tr>";
        $no++;
    }
    ?>
    </tbody>
  </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalTambahAlat" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header"><h5 class="modal-title">Tambah Alat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <label>Nama Alat</label>
          <input name="nama_alat" class="form-control mb-2" required>
          <label>Kategori</label>
          <input name="kategori" class="form-control mb-2" required>
          <label>Kondisi</label>
          <select name="kondisi" class="form-select mb-2"><option>Baik</option><option>Rusak</option></select>
          <label>Jumlah</label>
          <input type="number" name="jumlah" class="form-control" required>
        </div>
        <div class="modal-footer"><button name="simpan_alat" class="btn btn-primary">Simpan</button><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button></div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
