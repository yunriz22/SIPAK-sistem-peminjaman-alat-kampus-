<?php
include "koneksi.php";
?>
<h3>📦 Data Alat</h3>
<table class="table table-bordered table-hover">
<thead class="table-primary"><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Kondisi</th><th>Jumlah</th></tr></thead>
<tbody>
<?php
$res = mysqli_query($koneksi,"SELECT * FROM alat ORDER BY id_alat DESC");
$no=1;
while($r = mysqli_fetch_assoc($res)){
    echo "<tr>
      <td>{$no}</td>
      <td>".htmlspecialchars($r['nama_alat'])."</td>
      <td>".htmlspecialchars($r['kategori'])."</td>
      <td>".htmlspecialchars($r['kondisi'])."</td>
      <td class='text-center'>".(int)$r['jumlah']."</td>
    </tr>";
    $no++;
}
?>
</tbody>
</table>
