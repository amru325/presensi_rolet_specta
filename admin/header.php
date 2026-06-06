<?php
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - Presensi Rolet Specta</title>

<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f9;
    overflow-x: hidden;
}

/* ===== TOPBAR ===== */
.navbar-custom {
    background-color: #1f2933; 
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    height: 60px;
}

.burger-btn {
    background: none;
    border: none;
    color: white;
    font-size: 26px;
    cursor: pointer;
    padding: 0;
    transition: transform 0.2s;
}

.burger-btn:hover {
    transform: scale(1.1);
}

/* Layar gelap saat sidebar HP terbuka */
.sidebar-overlay {
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1030;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.sidebar-overlay.active {
    display: block;
    opacity: 1;
}

/* Hilangkan efek gelap overlay jika dibuka dari PC */
@media (min-width: 992px) {
    .sidebar-overlay { display: none !important; }
}
</style>
</head>

<body>

<nav class="navbar navbar-expand navbar-dark navbar-custom fixed-top">
    <div class="container-fluid px-3 px-md-4">
        
        <div class="d-flex align-items-center gap-3">
            <button class="burger-btn" onclick="toggleSidebar()">☰</button>
            <a class="navbar-brand fw-bold m-0" href="dashboard.php" style="font-size: 18px; letter-spacing: 0.5px;">
                Rolet Specta Admin
            </a>
        </div>

        <div class="d-flex align-items-center text-white">
            <span class="badge bg-danger rounded-pill px-3 py-2 fw-semibold">🔑 Panel Admin</span>
        </div>

    </div>
</nav>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    // Membuka/menutup Sidebar
    document.getElementById('sidebarAdmin').classList.toggle('active');
    
    // Menampilkan layar gelap (Hanya berlaku di HP)
    document.getElementById('sidebarOverlay').classList.toggle('active');
    
    // Memperlebar/menyempitkan area konten utama
    let mainContent = document.getElementById('mainContent');
    if(mainContent) {
        mainContent.classList.toggle('active');
    }
}
</script>