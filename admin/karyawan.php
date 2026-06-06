<?php 
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";
include "header.php";
include "sidebar.php";

$data = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY created_at DESC");
?>

<style>
/* Konten Utama Admin (Sesuai dengan Sidebar Toggle) */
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
}

.table-custom td {
    vertical-align: middle;
    font-size: 14px;
    color: #334155;
    white-space: nowrap;
    padding: 12px;
}

/* Foto Profil di Tabel */
.foto-karyawan {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e2e8f0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.foto-placeholder {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    border-radius: 50%;
    color: #94a3b8;
    font-weight: bold;
    border: 2px dashed #cbd5e1;
}

/* Tombol Aksi */
.btn-aksi {
    padding: 6px 12px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 6px;
}
</style>

<div class="admin-content" id="mainContent">

    <div class="card card-data">
        <div class="card-body p-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <h4 class="fw-bold m-0 text-dark">👥 Data Karyawan</h4>
                <a href="tambah_karyawan.php" class="btn btn-primary fw-semibold rounded-pill px-4 py-2 shadow-sm">
                    + Tambah Karyawan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Jabatan</th>
                            <th>Shift</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i>Belum ada data karyawan.</i>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; while($row = mysqli_fetch_assoc($data)) : ?>
                            <tr>
                                <td class="text-center fw-semibold text-secondary"><?= $no++ ?></td>

                                <td>
                                    <?php if (!empty($row['foto'])) : ?>
                                        <img src="../uploads/karyawan/<?= $row['foto'] ?>" class="foto-karyawan" alt="Foto">
                                    <?php else : ?>
                                        <div class="foto-placeholder">?</div>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="text-secondary"><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                <td><?= ucfirst($row['shift']) ?></td>
                                
                                <td class="text-center">
                                    <?php if($row['status'] == 'aktif'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill">Nonaktif</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit_karyawan.php?id=<?= $row['id_karyawan'] ?>" class="btn btn-primary btn-sm btn-aksi">
                                            ✏️ Edit
                                        </a>

                                        <a href="hapus_karyawan.php?id=<?= $row['id_karyawan'] ?>" 
                                           class="btn btn-danger btn-sm btn-aksi"
                                           onclick="return confirm('Yakin ingin menghapus karyawan (<?= $row['nama'] ?>)? Data akan hilang permanen!')">
                                            🗑️ Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div> </div>
    </div>
</div>

</body>
</html>