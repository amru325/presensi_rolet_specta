<?php
require_once "../config/session_karyawan.php";
include "header.php";
?>

<style>
.dashboard-wrap {
    margin-top: 40px;
    margin-bottom: 50px;
}

/* Desain Card Putih Clean */
.card-menu {
    background: #fff;
    border-radius: 12px;
    padding: 30px 15px;
    text-align: center;
    text-decoration: none;
    color: #333;
    display: block;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    transition: all 0.2s ease-in-out;
    border: 1px solid #f0f0f0;
}

.card-menu:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
    color: #0984e3;
}

.ikon-menu {
    font-size: 40px;
    display: block;
    margin-bottom: 12px;
}

.judul-menu {
    font-size: 16px;
    font-weight: 600;
}
</style>

<div class="container dashboard-wrap">
    
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Karyawan</h3>
        <p class="text-secondary">Halo, <b class="text-dark"><?= $_SESSION['karyawan']['nama']; ?></b></p>
    </div>

    <div class="row g-4">
        
        <div class="col-6 col-md-4">
            <a href="absen_masuk.php" class="card-menu">
                <span class="ikon-menu">🕘</span>
                <span class="judul-menu">Absen Masuk</span>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="absen_pulang.php" class="card-menu">
                <span class="ikon-menu">🕔</span>
                <span class="judul-menu">Absen Pulang</span>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="izin.php" class="card-menu">
                <span class="ikon-menu">📝</span>
                <span class="judul-menu">Izin</span>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="riwayat.php" class="card-menu">
                <span class="ikon-menu">📄</span>
                <span class="judul-menu">Riwayat Hari Ini</span>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="riwayat_izin.php" class="card-menu">
                <span class="ikon-menu">📋</span>
                <span class="judul-menu">Riwayat Izin</span>
            </a>
        </div>

        <div class="col-6 col-md-4">
            <a href="riwayat_bulanan.php" class="card-menu">
                <span class="ikon-menu">📅</span>
                <span class="judul-menu">Riwayat Bulanan</span>
            </a>
        </div>

    </div>
</div>

</body>
</html>