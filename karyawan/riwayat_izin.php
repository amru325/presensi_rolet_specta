<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";
include "header.php";

$id_karyawan = $_SESSION['karyawan']['id'];

// Ambil data izin berdasarkan karyawan yang login
$data = mysqli_query($koneksi, "
    SELECT * FROM izin 
    WHERE id_karyawan='$id_karyawan'
    ORDER BY created_at DESC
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

/* Kustomisasi Tampilan Foto Bukti */
.img-bukti {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 2px;
    transition: transform 0.2s;
}

.img-bukti:hover {
    transform: scale(1.5);
    cursor: pointer;
}

/* Keterangan Teks Ttengah/Kiri */
.alasan-text {
    font-size: 14px;
    max-width: 200px;
    white-space: normal;
    text-align: left !important;
    margin: 0 auto;
}
</style>

<div class="container riwayat-wrap">
    
    <div class="card-riwayat">
        <h4 class="fw-bold mb-4">📋 Riwayat Izin Saya</h4>

        <div class="table-responsive">
            <table class="table table-hover table-bordered table-custom mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis Izin</th>
                        <th>Alasan / Catatan</th>
                        <th>Status</th>
                        <th>Bukti Surat/Foto</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($data) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i>Belum ada riwayat pengajuan izin.</i>
                        </td>
                    </tr>
                <?php else: ?>
                    
                    <?php while($row = mysqli_fetch_assoc($data)): ?>

                    <?php
                    // Menentukan Warna Badge Bootstrap berdasarkan Status
                    $badge_class = '';
                    if ($row['status'] == 'pending') {
                        $badge_class = 'bg-warning text-dark';
                    } elseif ($row['status'] == 'disetujui') {
                        $badge_class = 'bg-success';
                    } else {
                        $badge_class = 'bg-danger';
                    }
                    ?>

                    <tr>
                        <td class="text-nowrap fw-semibold text-secondary">
                            <?= date('d M Y', strtotime($row['tanggal'])) ?>
                        </td>
                        
                        <td class="fw-bold"><?= ucfirst($row['jenis']) ?></td>
                        
                        <td>
                            <div class="alasan-text text-secondary">
                                <?= !empty($row['alasan']) ? htmlspecialchars($row['alasan']) : '-' ?>
                            </div>
                        </td>

                        <td>
                            <span class="badge <?= $badge_class ?> px-3 py-2 rounded-pill">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>

                        <td>
                            <?php if(!empty($row['foto_bukti'])): ?>
                                <img class="img-bukti" src="../uploads/izin/<?= $row['foto_bukti'] ?>" alt="Bukti">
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