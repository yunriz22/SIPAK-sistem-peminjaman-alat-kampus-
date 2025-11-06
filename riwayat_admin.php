<?php
include "koneksi.php";

// ambil kata pencarian
$cari = $_GET['cari'] ?? '';

// ambil data riwayat dengan filter
$q = mysqli_query($koneksi, "
    SELECT * FROM riwayat_pengembalian 
    WHERE nama_peminjam LIKE '%$cari%' 
       OR nim LIKE '%$cari%' 
       OR nama_alat LIKE '%$cari%'
    ORDER BY id_riwayat DESC
");

// total semua denda
$totalSemuaDenda = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT SUM(denda) AS total FROM riwayat_pengembalian")
)['total'] ?? 0;
?>

<div class="card p-4 card-dashboard">

    <h3 class="text-primary mb-3">📜 Riwayat Pengembalian (Admin)</h3>

    <!-- Form Pencarian -->
    <form method="GET" class="mb-3">
        <input type="hidden" name="page" value="riwayat">
        <div class="input-group">
            <input type="text" name="cari" class="form-control"
                placeholder="Cari nama, NIM, atau nama alat..."
                value="<?= htmlspecialchars($cari) ?>">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <!-- Total denda dari semua data -->
    <div class="alert alert-info">
        <b>Total Semua Denda:</b>
        Rp <?= number_format($totalSemuaDenda, 0, ',', '.') ?>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>NIM</th>
                <th>Kelas</th>
                <th>Nama Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Tgl Pengembalian</th>
                <th>Denda</th>
                <th>KTP</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $no = 1;
        $totalCari = 0; // total denda dari hasil pencarian

        while ($r = mysqli_fetch_assoc($q)) {
            $totalCari += $r['denda'];

            echo "<tr>
                <td class='text-center'>$no</td>
                <td>{$r['nama_peminjam']}</td>
                <td>{$r['nim']}</td>
                <td>{$r['kelas']}</td>
                <td>{$r['nama_alat']}</td>
                <td>{$r['tgl_pinjam']}</td>
                <td>{$r['tgl_kembali']}</td>
                <td>{$r['tgl_pengembalian']}</td>
                <td class='text-end'>Rp ".number_format($r['denda'],0,',','.')."</td>
                <td class='text-center'>
                    <a href='uploads/{$r['foto_ktp']}' target='_blank'>Lihat</a>
                </td>
            </tr>";
            $no++;
        }
        ?>
        </tbody>
    </table>

    <!-- Total denda untuk data yang ditampilkan -->
    <div class="alert alert-warning mt-2">
        <b>Total Denda Hasil Pencarian:</b>
        Rp <?= number_format($totalCari, 0, ',', '.') ?>
    </div>

</div>
