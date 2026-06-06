<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";

/* ===== VALIDASI SESSION ===== */
if (!isset($_SESSION['karyawan']) || !is_array($_SESSION['karyawan'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['karyawan']['id'] ?? null;
if (!$id) {
    header("Location: ../auth/login.php");
    exit;
}

/* ===== AMBIL DATA USER ===== */
$q = mysqli_query($koneksi, "SELECT nama, foto FROM karyawan WHERE id_karyawan='$id'");
$user = mysqli_fetch_assoc($q);

$namaFile = $user['foto'];

if (!empty($namaFile) && file_exists("../uploads/karyawan/" . $namaFile)) {
    $foto = "../uploads/karyawan/" . $namaFile;
} else {
    $foto = "../assets/img/default-user.png";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Presensi Rolet Specta</title>

<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Header Hitam Simpel */
.navbar-dark-custom {
    background-color: #222;
    padding: 10px 0;
}

.foto-profil {
    width: 35px;
    height: 35px;
    object-fit: cover;
    border: 2px solid #fff;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand navbar-dark navbar-dark-custom shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold m-0" href="dashboard.php" style="font-size: 18px;">
            Presensi Rolet Specta
        </a>
        
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 py-0 text-white" href="#" id="dropProfil" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?= $foto ?>" class="rounded-circle foto-profil" alt="Foto">
                    <span class="fw-semibold">
                        <?php 
                        // Mengambil kata pertama dari nama
                        echo explode(" ", trim($user['nama']))[0]; 
                        ?>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3" aria-labelledby="dropProfil">
                    <li><a class="dropdown-item" href="profil.php">👤 Profil Saya</a></li>
                    <li><a class="dropdown-item" href="ganti_password.php">🔑 Ganti Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger fw-bold" href="../logout.php">🚪 Logout</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>