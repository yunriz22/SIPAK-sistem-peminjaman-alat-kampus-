<?php
// peminjaman_admin.php - list, add, kembalikan (denda otomatis)
include "koneksi.php";

/* ==========================================================
   1) SIMPAN PEMINJAMAN BARU
   ========================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_peminjaman'])) {

    $nama = $_POST['nama_peminjam'];
    $nim = $_POST['nim'];
    $kelas = $_POST['kelas'];
    $nohp = $_POST['nohp'];
    $id_alat = $_POST['id_alat'];

    // format tanggal
    $tgl_pinjam  = $_POST['tgl_pinjam'] . " 00:00:00";
    $tgl_kembali = $_POST['tgl_kembali'] . " 00:00:00";

    $foto = NULL;

    /* ===== Upload foto KTP (jika ada) ===== */
    if (!empty($_FILES['foto_ktp']['name'])) {

        $file = $_FILES['foto_ktp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array($ext, $allowed)) {

            if (!is_dir("uploads")) mkdir("uploads", 0777);

            $foto = uniqid("ktp_") . "." . $ext;
            move_uploaded_file($file['tmp_name'], "uploads/" . $foto);
        }
    }

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO peminjaman (nama_peminjam,nim,kelas,nohp,id_alat,tgl_pinjam,tgl_kembali,status,foto_ktp,denda)
         VALUES (?,?,?,?,?,?,?,?,?,0)"
    );
    $status = "Dipinjam";

    mysqli_stmt_bind_param($stmt, "ssssissss",
        $nama, $nim, $kelas, $nohp, $id_alat,
        $tgl_pinjam, $tgl_kembali, $status, $foto
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('Peminjaman berhasil disimpan!'); 
          window.location='index_admin.php?page=peminjaman';</script>";
    exit;
}


/* ==========================================================
   2) KEMBALIKAN PEMINJAMAN (HITUNG DENDA)
   ========================================================== */
if (isset($_GET['kembali'])) {
    $id = (int)$_GET['kembali'];

    // ambil data lengkap dari peminjaman
    $q = mysqli_query($koneksi, 
        "SELECT p.*, a.nama_alat 
         FROM peminjaman p 
         LEFT JOIN alat a ON p.id_alat = a.id_alat
         WHERE id_peminjaman='$id'"
    );
    $data = mysqli_fetch_assoc($q);

    if ($data) {

        // hitung denda
        $deadline = strtotime($data['tgl_kembali']);
        $now = time();
        $selisih = $now - $deadline;
        $denda = ($selisih > 0) ? ceil($selisih/3600) * 2000 : 0;

        // waktu pengembalian real
        $tgl_pengembalian = date("Y-m-d H:i:s");

        // MASUKKAN KE TABEL RIWAYAT
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO riwayat_pengembalian 
             (nama_peminjam, nim, kelas, nohp, nama_alat, 
              tgl_pinjam, tgl_kembali, tgl_pengembalian, denda, foto_ktp)
             VALUES (?,?,?,?,?,?,?,?,?,?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssssssss",
            $data['nama_peminjam'],
            $data['nim'],
            $data['kelas'],
            $data['nohp'],
            $data['nama_alat'],
            $data['tgl_pinjam'],
            $data['tgl_kembali'],
            $tgl_pengembalian,
            $denda,
            $data['foto_ktp']
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // HAPUS dari tabel peminjaman
        mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman='$id'");

        echo "<script>alert('Barang dikembalikan. Denda: Rp " . number_format($denda, 0, ',', '.') . "');
              window.location='index_admin.php?page=peminjaman';</script>";
        exit;
    }
}


/* ==========================================================
   3) PENCARIAN
   ========================================================== */
$cari = $_GET['cari'] ?? '';

?>
<div class="card p-4 card-dashboard">

    <div class="d-flex justify-content-between mb-3">
        <h3 class="text-primary mb-0">📦 Data Peminjaman</h3>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPinjam">
            + Tambah Peminjaman
        </button>
    </div>

    <form method="GET" class="mb-3">
        <input type="hidden" name="page" value="peminjaman">
        <div class="input-group">
            <input type="text" name="cari" class="form-control"
                   placeholder="Cari nama peminjam atau alat..."
                   value="<?= htmlspecialchars($cari) ?>">
            <button class="btn btn-outline-primary">Cari</button>
        </div>
    </form>

    <table class="table table-hover table-bordered align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Kelas</th>
                <th>Alat</th>
                <th>No HP</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>KTP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $no = 1;

        $sql = "
            SELECT p.*, a.nama_alat 
            FROM peminjaman p
            LEFT JOIN alat a ON p.id_alat = a.id_alat
            WHERE p.nama_peminjam LIKE '%$cari%' OR a.nama_alat LIKE '%$cari%'
            ORDER BY p.id_peminjaman DESC
        ";

        $query = mysqli_query($koneksi, $sql);

        while ($d = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= htmlspecialchars($d['nama_peminjam']) ?></td>
                <td><?= htmlspecialchars($d['nim']) ?></td>
                <td><?= htmlspecialchars($d['kelas']) ?></td>
                <td><?= htmlspecialchars($d['nama_alat']) ?></td>
                <td><?= htmlspecialchars($d['nohp']) ?></td>
                <td><?= $d['tgl_pinjam'] ?></td>
                <td><?= $d['tgl_kembali'] ?></td>

                <td class="text-center">
                    <span class="badge bg-<?= $d['status']=='Dipinjam' ? 'warning' : 'success' ?>">
                        <?= $d['status'] ?>
                    </span>
                </td>

                <td class="text-end">
                    Rp <?= number_format($d['denda'], 0, ",", ".") ?>
                </td>

                <td class="text-center">
                    <?php if (!empty($d['foto_ktp'])): ?>
                        <a href="uploads/<?= $d['foto_ktp'] ?>" target="_blank">Lihat</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>

                <td class="text-center">
                    <?php if ($d['status'] == 'Dipinjam'): ?>
                        <a href="index_admin.php?page=peminjaman&kembali=<?= $d['id_peminjaman'] ?>"
                           class="btn btn-success btn-sm"
                           onclick="return confirm('Konfirmasi pengembalian?')">
                           Kembalikan
                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>


<!-- MODAL TAMBAH PEMINJAMAN -->
<div class="modal fade" id="modalTambahPinjam" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3">

                    <div class="col-md-6">
                        <label>Nama Peminjam</label>
                        <input name="nama_peminjam" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>NIM</label>
                        <input name="nim" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>Kelas</label>
                        <input name="kelas" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>No HP</label>
                        <input name="nohp" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Alat</label>
                        <select name="id_alat" class="form-select" required>
                            <option value="">-- Pilih Alat --</option>
                            <?php
                            $alat = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY nama_alat");
                            while ($a = mysqli_fetch_assoc($alat)) {
                                echo "<option value='{$a['id_alat']}'>{$a['nama_alat']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Kembali</label>
                        <input type="date" name="tgl_kembali" class="form-control" required>
                    </div>

                    <div class="col-md-12">
                        <label>Foto KTP (Opsional)</label>
                        <input type="file" name="foto_ktp" accept="image/*" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" name="simpan_peminjaman">Simpan</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
