<?php
include "koneksi.php";
?>
<h3>👥 Data Peminjam</h3>
<table class="table table-bordered table-hover">
<thead class="table-primary"><tr><th>No</th><th>Nama</th><th>NIM</th><th>Kelas</th><th>Alat</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
<tbody>
<?php
$q = "SELECT p.*, a.nama_alat FROM peminjaman p LEFT JOIN alat a ON p.id_alat=a.id_alat ORDER BY p.id_peminjaman DESC";
$res = mysqli_query($koneksi, $q);
$no=1;
while ($r = mysqli_fetch_assoc($res)) {
    echo "<tr>
      <td>{$no}</td>
      <td>".htmlspecialchars($r['nama_peminjam'])."</td>
      <td>".htmlspecialchars($r['nim'])."</td>
      <td>".htmlspecialchars($r['kelas'])."</td>
      <td>".htmlspecialchars($r['nama_alat'])."</td>
      <td>".htmlspecialchars($r['tgl_pinjam'])."</td>
      <td>".htmlspecialchars($r['tgl_kembali'])."</td>
      <td>".htmlspecialchars($r['status'])."</td>
    </tr>";
    $no++;
}
?>
</tbody>
</table>
