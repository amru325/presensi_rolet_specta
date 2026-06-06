<style>
.sidebar {
    width: 250px;
    height: 100vh;
    background: #27323f; 
    position: fixed;
    top: 60px; 
    left: 0; /* Default Tampil di PC */
    padding-top: 25px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    z-index: 1040;
}

/* Saat tombol ☰ ditekan di PC -> Sembunyikan Sidebar */
.sidebar.active {
    left: -250px;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin: 6px 16px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #cbd5e1;
    padding: 12px 18px;
    border-radius: 8px;
    font-size: 14.5px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
    background: #e6451a; 
    color: #ffffff;
    transform: translateX(4px); 
}

/* RESPONSIVE UNTUK HP */
@media (max-width: 991.98px) {
    .sidebar {
        left: -260px; /* Default Sembunyi di HP */
        top: 0;
        padding-top: 70px;
    }
    /* Saat tombol ☰ ditekan di HP -> Tampilkan Sidebar */
    .sidebar.active {
        left: 0;
    }
}
</style>

<div class="sidebar" id="sidebarAdmin">
    <div class="text-center mb-4 d-none d-lg-block">
        <span class="text-muted" style="font-size: 12px; font-weight: 600; letter-spacing: 1px;">MENU UTAMA</span>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">🏠 Dashboard</a></li>
        <li><a href="karyawan.php" class="<?= basename($_SERVER['PHP_SELF'])=='karyawan.php'?'active':'' ?>">👥 Data Karyawan</a></li>
        <li><a href="laporan.php" class="<?= basename($_SERVER['PHP_SELF'])=='laporan.php'?'active':'' ?>">📊 Laporan Presensi</a></li>
        <li><a href="izin.php" class="<?= basename($_SERVER['PHP_SELF'])=='izin.php'?'active':'' ?>">📄 Manajemen Izin</a></li>
        <li><a href="ganti_password.php" class="<?= basename($_SERVER['PHP_SELF'])=='ganti_password.php'?'active':'' ?>">🔐 Ganti Password</a></li>
        
        <li class="mt-4">
            <a href="../logout.php" style="background-color: rgba(231, 76, 60, 0.1); color: #ff6b6b;">
                🚪 Logout
            </a>
        </li>
    </ul>
</div>