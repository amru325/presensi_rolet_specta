<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";
include "header.php";

$id_karyawan = $_SESSION['karyawan']['id'];
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// Array nama bulan Bahasa Indonesia
$nama_bulan_indo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

// 1. Ambil data absensi bulanan
$data = mysqli_query($koneksi, "
    SELECT * FROM absensi 
    WHERE id_karyawan='$id_karyawan'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    ORDER BY tanggal DESC
");

/* ============================
   HITUNG RINGKASAN FINAL
   ============================ */
// HADIR & ALPA → dari tabel absensi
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

// IZIN → dari tabel izin (hanya yg disetujui)
$qIzin = mysqli_query($koneksi, "
    SELECT COUNT(*) as izin
    FROM izin
    WHERE id_karyawan='$id_karyawan'
    AND status='disetujui'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
");
$iz = mysqli_fetch_assoc($qIzin);

// GABUNG HASIL
$ringkas = [
    'hadir' => $abs['hadir'] ?? 0,
    'alpa'  => $abs['alpa'] ?? 0,
    'izin'  => $iz['izin'] ?? 0
];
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

/* Card Ringkasan */
.summary-box {
    border-radius: 10px;
    padding: 15px 10px;
    text-align: center;
    color: white;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}
.summary-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
    opacity: 0.9;
}
.summary-value {
    font-size: 24px;
    font-weight: 700;
    line-height: 1;
}

/* Teks Keterangan */
.keterangan-text {
    font-size: 13px;
    max-width: 250px;
    white-space: normal;
    text-align: left !important;
    margin: 0 auto;
}
</style>

<div class="container riwayat-wrap">
    
    <div class="card-riwayat">
        <h4 class="fw-bold mb-4">📅 Riwayat Absensi Bulanan</h4>

        <form method="GET" class="row g-2 align-items-center mb-4">
            <div class="col-auto">
                <select name="bulan" class="form-select fw-semibold">
                    <?php for($i=1; $i<=12; $i++): ?>
                        <option value="<?= $i ?>" <?= $i == $bulan ? 'selected' : '' ?>>
                            <?= $nama_bulan_indo[$i] ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-auto">
                <select name="tahun" class="form-select fw-semibold">
                    <?php for($t=2024; $t<=date('Y'); $t++): ?>
                        <option value="<?= $t ?>" <?= $t == $tahun ? 'selected' : '' ?>>
                            <?= $t ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary fw-semibold px-4">🔍 Tampilkan</button>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="summary-box bg-success">
                    <div class="summary-title">Hadir</div>
                    <div class="summary-value"><?= $ringkas['hadir'] ?></div>
                </div>
            </div>
            <div class="col-4">
                <div class="summary-box bg-warning text-dark">
                    <div class="summary-title">Izin</div>
                    <div class="summary-value"><?= $ringkas['izin'] ?></div>
                </div>
            </div>
            <div class="col-4">
                <div class="summary-box bg-danger">
                    <div class="summary-title">Alpa</div>
                    <div class="summary-value"><?= $ringkas['alpa'] ?></div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered table-custom mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($data) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i>Tidak ada data absensi pada bulan ini.</i>
                        </td>
                    </tr>
                <?php else: ?>
                    
                    <?php while($row = mysqli_fetch_assoc($data)): ?>

                    <?php
                    // Mapping Status ke Class Bootstrap
                    $badge_class = match(strtolower($row['status'])) {
                        'hadir' => 'bg-success',
                        'izin' => 'bg-warning text-dark',
                        'alpa' => 'bg-danger',
                        default => 'bg-secondary'
                    };
                    ?>

                    <tr>
                        <td class="text-nowrap fw-semibold text-secondary">
                            <?= date('d M Y', strtotime($row['tanggal'])) ?>
                        </td>
                        
                        <td><?= ucfirst($row['shift'] ?? '-') ?></td>
                        <td class="fw-bold text-success"><?= $row['jam_masuk'] ?? '-' ?></td>
                        <td class="fw-bold text-primary"><?= $row['jam_pulang'] ?? '-' ?></td>

                        <td>
                            <span class="badge <?= $badge_class ?> px-3 py-2 rounded-pill">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>

                        <td>
                            <div class="keterangan-text text-secondary">
                                <?= !empty($row['keterangan']) ? $row['keterangan'] : '-' ?>
                            </div>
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