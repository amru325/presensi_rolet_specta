<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";

// Ambil dan bersihkan ID
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');

if (!$id) {
    echo "<script>alert('❌ ID tidak valid!'); window.location='karyawan.php';</script>";
    exit;
}

// Proses Update Data
if(isset($_POST['update'])){
    $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $jabatan  = mysqli_real_escape_string($koneksi, trim($_POST['jabatan']));
    $shift    = !empty($_POST['shift']) ? $_POST['shift'] : 'tidak tetap';
    $status   = $_POST['status'];

    // Cek username ganda (kecuali miliknya sendiri)
    $cek_user = mysqli_query($koneksi, "SELECT id_karyawan FROM karyawan WHERE username='$username' AND id_karyawan != '$id'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('❌ Gagal: Username tersebut sudah digunakan karyawan lain!'); window.history.back();</script>";
        exit;
    }

    $update = mysqli_query($koneksi, "UPDATE karyawan SET 
        nama='$nama',
        username='$username',
        jabatan='$jabatan',
        shift='$shift',
        status='$status'
        WHERE id_karyawan='$id'
    ");

    if ($update) {
        echo "<script>alert('✅ Data karyawan berhasil diperbarui!'); window.location='karyawan.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal menyimpan perubahan data.'); window.history.back();</script>";
    }
    exit;
}

// Ambil Data Saat Ini
$data = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    echo "<script>alert('❌ Data karyawan tidak ditemukan!'); window.location='karyawan.php';</script>";
    exit;
}

// Panggil Header & Sidebar setelah logika PHP selesai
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

/* Kustomisasi Form Card */
.card-form {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
    max-width: 600px; 
    margin: 0 auto;
}

.form-label {
    font-size: 14px;
    color: #334155;
}

.form-control, .form-select {
    padding: 10px 15px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    font-size: 14.5px;
}

.form-control:focus, .form-select:focus {
    border-color: #3b82f6; /* Warna biru untuk Edit */
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
}

.text-asterisk {
    color: #ef4444;
}
</style>

<div class="admin-content" id="mainContent">
    <div class="card card-form">
        <div class="card-body p-4 p-md-5">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">✏️ Edit Karyawan</h4>
                <p class="text-muted" style="font-size: 14px;">Perbarui data profil <b><?= htmlspecialchars($row['nama']) ?></b></p>
            </div>

            <form method="POST">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-asterisk">*</span></label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-asterisk">*</span></label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($row['username']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jabatan <span class="text-asterisk">*</span></label>
                        <input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($row['jabatan']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Shift</label>
                        <select name="shift" class="form-select">
                            <option value="tidak tetap" <?= $row['shift'] == "tidak tetap" ? "selected" : "" ?>>Tidak Tetap</option>
                            <option value="pagi" <?= $row['shift'] == "pagi" ? "selected" : "" ?>>Pagi</option>
                            <option value="middle" <?= $row['shift'] == "middle" ? "selected" : "" ?>>Middle</option>
                            <option value="sore" <?= $row['shift'] == "sore" ? "selected" : "" ?>>Sore</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-semibold">Status <span class="text-asterisk">*</span></label>
                        <select name="status" class="form-select">
                            <option value="aktif" <?= $row['status'] == "aktif" ? "selected" : "" ?>>🟢 Aktif (Bisa Login)</option>
                            <option value="nonaktif" <?= $row['status'] == "nonaktif" ? "selected" : "" ?>>🔴 Nonaktif (Akses Ditutup)</option>
                        </select>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex gap-2 mt-2">
                    <button type="submit" name="update" class="btn btn-primary fw-semibold w-100">
                        💾 Simpan Perubahan
                    </button>
                    <a href="karyawan.php" class="btn btn-light border fw-semibold w-100 text-secondary">
                        Batal
                    </a>
                </div>
            </form>
            
        </div>
    </div>
</div>

</body>
</html>