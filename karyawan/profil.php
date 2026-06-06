<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";
include "header.php";

$id = $_SESSION['karyawan']['id'];
$q = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan='$id'");
$data = mysqli_fetch_assoc($q);
?>

<style>
.profile-wrap {
    margin-top: 40px;
    margin-bottom: 50px;
}

/* Card Utama Profil */
.profile-card {
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
}

/* Container untuk Foto Profil */
.profile-img-container {
    text-align: center;
    margin-bottom: 25px;
}

.avatar-large {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #0984e3;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Detail Info Karyawan */
.info-label {
    font-size: 13px;
    color: #888;
    margin-bottom: 2px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 16px;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 1px solid #eee;
}

/* Kotak Upload Foto */
.upload-box {
    background: #f8f9fa;
    border: 1px dashed #ccc;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    margin-top: 20px;
}

/* Kustomisasi Tombol Pilih File */
.custom-file-input::-webkit-file-upload-button {
    visibility: hidden;
}
.custom-file-input::before {
    content: 'Pilih Foto Baru';
    display: inline-block;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 6px;
    padding: 8px 15px;
    outline: none;
    white-space: nowrap;
    cursor: pointer;
    font-weight: 500;
    color: #444;
    transition: all 0.2s;
}
.custom-file-input:hover::before {
    background: #f1f1f1;
}
.custom-file-input:active::before {
    background: #e1e1e1;
}

.badge-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}
</style>

<div class="container profile-wrap">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="profile-card">
                
                <div class="profile-img-container">
                    <?php if(!empty($data['foto'])): ?>
                        <img class="avatar-large" src="../uploads/karyawan/<?= $data['foto'] ?>" alt="Foto Profil">
                    <?php else: ?>
                        <img class="avatar-large" src="../assets/img/default-user.png" alt="Default Profil">
                    <?php endif; ?>
                </div>

                <h4 class="text-center fw-bold mb-4">Profil Saya</h4>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value"><?= htmlspecialchars($data['nama']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Username</div>
                        <div class="info-value"><?= htmlspecialchars($data['username']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Jabatan</div>
                        <div class="info-value"><?= htmlspecialchars($data['jabatan']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-label">Status</div>
                        <div class="info-value border-0 pb-0">
                            <?php if(strtolower($data['status']) == 'aktif'): ?>
                                <span class="badge bg-success badge-status">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger badge-status"><?= ucfirst($data['status']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="upload-box">
                    <h6 class="fw-bold mb-3">🖼 Ganti Foto Profil</h6>
                    <form action="update_foto.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <input type="file" name="foto" class="form-control custom-file-input" accept="image/*" required>
                            <small class="text-muted d-block mt-2">Maksimal ukuran file: 2MB. Format: JPG/PNG.</small>
                        </div>
                        
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Foto</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary px-4 fw-semibold">Kembali</a>
                        </div>
                    </form>
                </div>

            </div> </div>
    </div>
</div>

</body>
</html>