<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";
include "header.php";
include "sidebar.php";

/* AMBIL LIST KARYAWAN UNTUK FILTER */
$karyawan_list = mysqli_query($koneksi, "SELECT id_karyawan, nama FROM karyawan ORDER BY nama ASC");

/* MODE LAPORAN */
$mode = $_GET['mode'] ?? 'harian';
$id_karyawan = $_GET['id_karyawan'] ?? '';

// Array Nama Bulan Indonesia
$nama_bulan_indo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

if ($mode == 'bulanan') {
    $bulan = $_GET['bulan'] ?? date('m');
    $tahun = $_GET['tahun'] ?? date('Y');
    
    $where = "WHERE MONTH(absensi.tanggal)='$bulan' AND YEAR(absensi.tanggal)='$tahun'";
    if ($id_karyawan != '') { $where .= " AND absensi.id_karyawan='$id_karyawan'"; }

    $data = mysqli_query($koneksi, "
        SELECT absensi.*, karyawan.nama 
        FROM absensi 
        JOIN karyawan ON absensi.id_karyawan = karyawan.id_karyawan
        $where
        ORDER BY absensi.tanggal ASC
    ");
} else {
    $tanggal = date('Y-m-d');
    
    $where = "WHERE absensi.tanggal='$tanggal'";
    if ($id_karyawan != '') { $where .= " AND absensi.id_karyawan='$id_karyawan'"; }

    $data = mysqli_query($koneksi, "
        SELECT absensi.*, karyawan.nama 
        FROM absensi 
        JOIN karyawan ON absensi.id_karyawan = karyawan.id_karyawan
        $where
        ORDER BY absensi.created_at DESC
    ");
}

// ===========================
// HITUNG RINGKASAN BULANAN
// ===========================
$ringkas = null;

if($mode == 'bulanan' && $id_karyawan != ''){

    // HADIR & ALPA dari absensi
    $qAbsensi = mysqli_query($koneksi, "
        SELECT 
            SUM(status='hadir') as hadir,
            SUM(status='alpa') as alpa
        FROM absensi
        WHERE id_karyawan='$id_karyawan'
        AND MONTH(tanggal)='$bulan'
        AND YEAR(tanggal)='$tahun'
    ");
    $abs = mysqli_fetch_assoc($qAbsensi);

    // IZIN dari tabel izin
    $qIzin = mysqli_query($koneksi, "
        SELECT COUNT(*) as izin
        FROM izin
        WHERE id_karyawan='$id_karyawan'
        AND status='disetujui'
        AND MONTH(tanggal)='$bulan'
        AND YEAR(tanggal)='$tahun'
    ");
    $iz = mysqli_fetch_assoc($qIzin);

    $ringkas = [
        'hadir' => $abs['hadir'] ?? 0,
        'alpa'  => $abs['alpa'] ?? 0,
        'izin'  => $iz['izin'] ?? 0
    ];
}
?>

<style>
/* Konten Utama Admin */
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
    background-color: #1f2933 !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 14px;
    white-space: nowrap;
    padding: 15px 12px;
    text-align: center;
}

.table-custom td {
    vertical-align: middle;
    font-size: 14px;
    color: #334155;
    padding: 12px;
    text-align: center;
}

.img-absen {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    transition: transform 0.2s;
}

.img-absen:hover {
    transform: scale(2.5);
    position: relative;
    z-index: 10;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.keterangan-text {
    font-size: 13px;
    max-width: 200px;
    white-space: normal;
    text-align: left !important;
    margin: 0 auto;
}

/* Card Summary Bulanan */
.summary-box {
    border-radius: 10px;
    padding: 15px 10px;
    text-align: center;
    color: white;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}
.summary-title { font-size: 14px; font-weight: 600; margin-bottom: 5px; opacity: 0.9; }
.summary-value { font-size: 24px; font-weight: 700; line-height: 1; }
</style>

<div class="admin-content" id="mainContent">
    <div class="card card-data">
        <div class="card-body p-4">
            
            <h4 class="fw-bold text-dark mb-3">📊 Laporan Presensi Karyawan</h4>

            <!-- FORM FILTER -->
            <form method="GET" class="row g-2 align-items-end mb-4 bg-light p-3 rounded-3 border">
                <div class="col-md-2 col-6">
                    <label class="form-label fw-semibold" style="font-size: 13px;">Mode Laporan</label>
                    <select name="mode" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="harian" <?= $mode=='harian'?'selected':'' ?>>Harian</option>
                        <option value="bulanan" <?= $mode=='bulanan'?'selected':'' ?>>Bulanan</option>
                    </select>
                </div>

                <div class="col-md-3 col-6">
                    <label class="form-label fw-semibold" style="font-size: 13px;">Filter Karyawan</label>
                    <select name="id_karyawan" class="form-select form-select-sm">
                        <option value="">-- Semua Karyawan --</option>
                        <?php while($k = mysqli_fetch_assoc($karyawan_list)): ?>
                            <option value="<?= $k['id_karyawan'] ?>" <?= ($k['id_karyawan']==$id_karyawan)?'selected':'' ?>>
                                <?= htmlspecialchars($k['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <?php if($mode == 'bulanan'): ?>
                    <div class="col-md-2 col-6">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Bulan</label>
                        <select name="bulan" class="form-select form-select-sm">
                            <?php for($i=1;$i<=12;$i++): ?>
                                <option value="<?= $i ?>" <?= ($i==$bulan)?'selected':'' ?>>
                                    <?= $nama_bulan_indo[$i] ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="form-label fw-semibold" style="font-size: 13px;">Tahun</label>
                        <select name="tahun" class="form-select form-select-sm">
                            <?php for($t=2024;$t<=date('Y');$t++): ?>
                                <option value="<?= $t ?>" <?= ($t==$tahun)?'selected':'' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="col-md-3 mt-3 mt-md-0 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold w-100">
                        🔍 Tampilkan
                    </button>
                    <?php if($mode == 'bulanan'): ?>
                        <a href="export_presensi_csv.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&id_karyawan=<?= $id_karyawan ?>" 
                           class="btn btn-success btn-sm fw-semibold w-100" title="Download Excel/CSV">
                            ⬇️ Unduh
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- INDIKATOR WAKTU -->
            <div class="mb-3 text-muted fw-semibold">
                <?php if($mode=='harian'): ?>
                    📅 Menampilkan presensi tanggal: <span class="text-dark"><?= date('d F Y', strtotime($tanggal)) ?></span>
                <?php else: ?>
                    📅 Menampilkan presensi bulan: <span class="text-dark"><?= $nama_bulan_indo[(int)$bulan] ?> <?= $tahun ?></span>
                <?php endif; ?>
            </div>

            <!-- RINGKASAN (Muncul jika filter Karyawan di Mode Bulanan Aktif) -->
            <?php if($ringkas): ?>
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="summary-box bg-success">
                            <div class="summary-title">Total Hadir</div>
                            <div class="summary-value"><?= $ringkas['hadir'] ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="summary-box bg-warning text-dark">
                            <div class="summary-title">Total Izin</div>
                            <div class="summary-value"><?= $ringkas['izin'] ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="summary-box bg-danger">
                            <div class="summary-title">Total Alpa</div>
                            <div class="summary-value"><?= $ringkas['alpa'] ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- TABEL DATA -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="text-start">Nama</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Status</th>
                            <th>Keterangan Sistem</th>
                            <th>Foto Masuk</th>
                            <th>Foto Pulang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    <i>Tidak ada data absensi untuk filter ini.</i>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                            
                            <?php
                            $badge_class = match($row['status']) {
                                'hadir' => 'bg-success',
                                'izin' => 'bg-warning text-dark',
                                'alpa' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                            ?>

                            <tr>
                                <td class="fw-semibold text-secondary"><?= $no++ ?></td>
                                <td class="text-start fw-bold"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="text-nowrap"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= ucfirst($row['shift'] ?? '-') ?></td>
                                <td class="fw-semibold text-success"><?= $row['jam_masuk'] ?? '-' ?></td>
                                <td class="fw-semibold text-primary"><?= $row['jam_pulang'] ?? '-' ?></td>
                                
                                <td>
                                    <span class="badge <?= $badge_class ?> px-2 py-1">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="keterangan-text text-secondary">
                                        <?= !empty($row['keterangan']) ? htmlspecialchars($row['keterangan']) : '-' ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if($row['foto_masuk']): ?>
                                        <img src="../uploads/absen/<?= $row['foto_masuk'] ?>" class="img-absen">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td>
                                    <?php if($row['foto_pulang']): ?>
                                        <img src="../uploads/absen/<?= $row['foto_pulang'] ?>" class="img-absen">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>