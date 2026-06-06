<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";
include "header.php";
include "sidebar.php";

// Total karyawan
$qKaryawan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM karyawan");
$karyawan = mysqli_fetch_assoc($qKaryawan)['total'];

// Hadir hari ini
$tgl = date('Y-m-d');
$qHadir = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE tanggal='$tgl' AND status='hadir'");
$hadir = mysqli_fetch_assoc($qHadir)['total'];

// Izin hari ini
$qIzin = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM izin WHERE tanggal='$tgl'");
$izin = mysqli_fetch_assoc($qIzin)['total'];

// Absensi bulan ini
$bulan = date('m');
$tahun = date('Y');
$qBulanan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM absensi WHERE MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'");
$bulanan = mysqli_fetch_assoc($qBulanan)['total'];
?>

<style>
/* Konten Utama Admin */
.admin-content {
    margin-left: 250px; /* Ruang untuk sidebar di PC */
    padding: 85px 30px 40px;
    transition: all 0.3s ease;
}

/* Saat Sidebar ditutup di PC -> Konten jadi penuh (margin hilang) */
.admin-content.active {
    margin-left: 0;
}

@media (max-width: 991.98px) {
    .admin-content, .admin-content.active {
        margin-left: 0; /* Selalu penuh di HP */
        padding: 85px 15px 30px;
    }
}

/* Banner Selamat Datang */
.welcome-banner {
    background: linear-gradient(135deg, #e6451a 0%, #ff7b59 100%);
    color: white;
    border-radius: 16px;
    border: none;
}

/* Card Statistik Interaktif */
.stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
    transition: all 0.3s ease;
    text-decoration: none;
    display: block;
    color: inherit;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}

.stat-title {
    font-size: 14px;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 8px;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #1f2933;
    margin: 0;
}

.stat-icon {
    font-size: 35px;
    opacity: 0.8;
}
</style>

<div class="admin-content" id="mainContent">

    <div class="card welcome-banner shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-2">👋 Selamat Datang, Admin</h3>
            <p class="mb-0" style="opacity: 0.9;">Pantau dan kelola data presensi karyawan Rolet Specta dengan mudah hari ini.</p>
        </div>
    </div>

    <div class="row g-3 g-md-4">
    
        <div class="col-6 col-lg-3">
            <a href="karyawan.php" class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-title">Total Karyawan</div>
                    <div class="stat-icon">👥</div>
                </div>
                <div class="stat-value text-primary"><?= $karyawan ?></div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="laporan.php" class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-title">Hadir Hari Ini</div>
                    <div class="stat-icon">✅</div>
                </div>
                <div class="stat-value text-success"><?= $hadir ?></div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="izin.php" class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-title">Izin Hari Ini</div>
                    <div class="stat-icon">📄</div>
                </div>
                <div class="stat-value text-warning"><?= $izin ?></div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="laporan.php" class="stat-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-title">Absensi Bulan Ini</div>
                    <div class="stat-icon">📅</div>
                </div>
                <div class="stat-value text-dark"><?= $bulanan ?></div>
            </a>
        </div>

    </div>

</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>