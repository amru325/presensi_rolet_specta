<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";
include "header.php";

$id = $_SESSION['karyawan']['id'];
?>

<style>
.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    max-width: 420px;
    margin: 20px auto;
}

.card h2 {
    margin-bottom: 15px;
}

.form-group {
    margin-bottom: 12px;
}

.form-group label {
    font-weight: bold;
    font-size: 14px;
}

.form-control {
    width: 100%;
    padding: 9px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-top: 5px;
}

.form-control:focus {
    outline: none;
    border: 1px solid #e84118;
}

.btn {
    padding: 9px 14px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
}

.btn-simpan {
    background: #e84118;
    color: white;
}

.btn-simpan:hover {
    background: #c23616;
}

.btn-batal {
    background: #555;
    color: white;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-batal:hover {
    background: #333;
}

.info {
    font-size: 12px;
    color: #666;
}
</style>


<div class="card">

<h2>🔐 Ganti Password</h2>

<form action="proses_ganti_password.php" method="POST">

<div class="form-group">
    <label>Password Lama</label>
    <input type="password" name="password_lama" class="form-control" required>
</div>

<div class="form-group">
    <label>Password Baru</label>
    <input type="password" name="password_baru" class="form-control" required
    pattern="(?=.*[A-Z])(?=.*[\W]).{8,}"
    title="Minimal 8 karakter, 1 huruf kapital, dan 1 simbol">

    <div class="info">
        Minimal 8 karakter, ada huruf kapital & simbol
    </div>
</div>

<div class="form-group">
    <label>Konfirmasi Password Baru</label>
    <input type="password" name="konfirmasi" class="form-control" required>
</div>

<div style="display:flex; gap:8px; margin-top:10px;">
    <button type="submit" class="btn btn-simpan">
        💾 Simpan Perubahan
    </button>

    <a href="dashboard.php" class="btn btn-batal">
        ❌ Batal
    </a>
</div>

</form>
</div>
