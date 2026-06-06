<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";

$data = mysqli_query($koneksi, "
    SELECT izin.*, karyawan.nama 
    FROM izin 
    JOIN karyawan ON izin.id_karyawan = karyawan.id_karyawan
    ORDER BY izin.created_at DESC
");

include "header.php";
include "sidebar.php";
?>

<style>
/* Konten Utama Admin (Selaras dengan Sidebar Toggle) */
.admin-content {
    margin-left: 250px; 
    padding: 85px 30px 40px;
    transition: all 0.3s ease;
}

.admin-content.active {
    margin-left: 0;
}

@media (max-width: 991.98px) {
    .admin-content, .admin-content.active {
        margin-left: 0; 
        padding: 85px 15px 30px;
    }
}

/* Kustomisasi Card & Tabel */
.card-data {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
}

.table-custom th {
    background-color: #f8f9fa !important;
    color: #475569 !important;
    font-weight: 600;
    font-size: 14px;
    white-space: nowrap;
    padding: 15px 12px;
    border-bottom: 2px solid #e2e8f0;
    text-align: center;
}

.table-custom td {
    vertical-align: middle;
    font-size: 14px;
    color: #334155;
    padding: 12px;
    text-align: center;
}

/* Kustomisasi Tampilan Foto Bukti */
.img-bukti {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    padding: 2px;
    transition: transform 0.2s;
}

.img-bukti:hover {
    transform: scale(2.5);
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 10;
    position: relative;
}

/* Teks Alasan (Rata Kiri agar rapi jika panjang) */
.alasan-text {
    max-width: 200px;
    white-space: normal;
    text-align: left !important;
    margin: 0 auto;
    font-size: 13.5px;
}
</style>

<div class="admin-content" id="mainContent">
    <div class="card card-data">
        <div class="card-body p-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <div>
                    <h4 class="fw-bold m-0 text-dark">📄 Data Izin Karyawan</h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">Kelola persetujuan pengajuan izin dan sakit</p>
                </div>
            </div>

            <!-- Wrapper Tabel Responsif -->
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="text-start">Nama Karyawan</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th class="text-start">Alasan</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i>Belum ada data pengajuan izin.</i>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                            
                            <?php
                            // Pewarnaan Badge Bootstrap
                            $badge_class = match($row['status']) {
                                'pending' => 'bg-warning text-dark',
                                'disetujui' => 'bg-success',
                                'ditolak' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                            ?>

                            <tr>
                                <td class="fw-semibold text-secondary"><?= $no++ ?></td>
                                <td class="text-start fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="text-nowrap fw-semibold text-secondary"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                                <td class="fw-semibold"><?= ucfirst($row['jenis']) ?></td>
                                
                                <td>
                                    <div class="alasan-text text-secondary">
                                        <?= !empty($row['alasan']) ? htmlspecialchars($row['alasan']) : '-' ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if(!empty($row['foto_bukti'])): ?>
                                        <img src="../uploads/izin/<?= $row['foto_bukti'] ?>" class="img-bukti" alt="Bukti">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge <?= $badge_class ?> px-3 py-2 rounded-pill">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if($row['status'] == 'pending'): ?>
                                        <div class="d-flex justify-content-center gap-2">
                                            <!-- Tombol Terima -->
                                            <a href="proses_izin.php?id=<?= $row['id_izin'] ?>&aksi=terima" 
                                               class="btn btn-success btn-sm fw-semibold"
                                               onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI izin ini?')">
                                                ✅ Terima
                                            </a>
                                            <!-- Tombol Tolak -->
                                            <a href="proses_izin.php?id=<?= $row['id_izin'] ?>&aksi=tolak" 
                                               class="btn btn-danger btn-sm fw-semibold"
                                               onclick="return confirm('Apakah Anda yakin ingin MENOLAK izin ini?')">
                                                ❌ Tolak
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 13px;"><i>Sudah diproses</i></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div> <!-- End Table Responsive -->

        </div>
    </div>
</div>

</body>
</html>