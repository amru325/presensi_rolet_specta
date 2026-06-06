<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";
include "header.php";

$id_karyawan = $_SESSION['karyawan']['id'];
$tanggal = date('Y-m-d');

$data = mysqli_query($koneksi, "
    SELECT * FROM absensi 
    WHERE id_karyawan='$id_karyawan' 
    AND tanggal='$tanggal'
    ORDER BY jam_masuk DESC
");
?>

<style>
.riwayat-wrap {
    margin-top: 40px;
    margin-bottom: 50px;
}

.card-riwayat {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
}

/* Kustomisasi Header Tabel */
.table-custom th {
    background-color: #222 !important;
    color: #fff !important;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    white-space: nowrap;
}

.table-custom td {
    vertical-align: middle;
    text-align: center;
}

.img-absen {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 2px;
}

.keterangan-text {
    font-size: 13px;
    max-width: 200px;
    white-space: normal;
    text-align: left !important;
    margin: 0 auto;
}
</style>

<div class="container riwayat-wrap">
    
    <div class="card-riwayat">
        <h4 class="fw-bold mb-4">📄 Riwayat Absensi Hari Ini</h4>

        <div class="table-responsive">
            <table class="table table-hover table-bordered table-custom mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan Sistem</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($data) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i>Belum ada data absensi hari ini.</i>
                        </td>
                    </tr>
                <?php else: ?>
                    
                    <?php while($row = mysqli_fetch_assoc($data)): ?>

                    <?php
                    // Menentukan Warna Badge Status dengan Class Bootstrap
                    $badge_class = '';
                    if ($row['status'] == 'hadir') {
                        $badge_class = 'bg-success';
                    } elseif ($row['status'] == 'izin') {
                        $badge_class = 'bg-warning text-dark';
                    } else {
                        $badge_class = 'bg-danger';
                    }

                    // Menentukan Folder Foto
                    $folder = ($row['status'] == 'izin') ? 'izin' : 'absen';
                    ?>

                    <tr>
                        <td class="text-nowrap"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= ucfirst($row['shift']) ?></td>
                        <td class="fw-bold text-success"><?= $row['jam_masuk'] ?? '-' ?></td>
                        <td class="fw-bold text-primary"><?= $row['jam_pulang'] ?? '-' ?></td>
                        
                        <td>
                            <span class="badge <?= $badge_class ?> px-3 py-2 rounded-pill">
                                <?= strtoupper($row['status']) ?>
                            </span>
                        </td>

                        <td>
                            <div class="keterangan-text text-secondary">
                                <?= !empty($row['keterangan']) ? $row['keterangan'] : '-' ?>
                            </div>
                        </td>

                        <td>
                            <?php if($row['foto_masuk']): ?>
                                <img class="img-absen" src="../uploads/<?= $folder ?>/<?= $row['foto_masuk'] ?>" alt="Foto">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php endwhile; ?>
                <?php endif; ?>

                </tbody>
            </table>
        </div> <div class="mt-4 text-start">
            <a href="dashboard.php" class="btn btn-outline-secondary fw-semibold px-4">
                ⬅ Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>

</body>
</html>