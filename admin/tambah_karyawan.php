<?php
include "../config/session_admin.php";
include "header.php";
include "sidebar.php";
?>

<style>
/* Konten Utama Admin (Sesuai dengan Sidebar Toggle) */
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
    max-width: 600px; /* Membatasi lebar form agar rapi di tengah */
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
    border-color: #e6451a;
    box-shadow: 0 0 0 0.2rem rgba(230, 69, 26, 0.15);
}

.text-asterisk {
    color: #ef4444;
}
</style>

<div class="admin-content" id="mainContent">
    <div class="card card-form">
        <div class="card-body p-4 p-md-5">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">Tambah Karyawan</h4>
                <p class="text-muted" style="font-size: 14px;">Masukkan data profil untuk karyawan baru</p>
            </div>

            <form action="proses_tambah_karyawan.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-asterisk">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-asterisk">*</span></label>
                        <input type="text" name="username" class="form-control" placeholder="tanpa spasi" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Password <span class="text-asterisk">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Barista">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Shift</label>
                        <select name="shift" class="form-select">
                            <option value="">Tidak tetap</option>
                            <option value="pagi">Pagi</option>
                            <option value="middle">Middle</option>
                            <option value="sore">Sore</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Foto Profil</label>
                        <input type="file" name="foto" class="form-control" accept="image/jpeg, image/png">
                        <div class="form-text" style="font-size: 12px;">Format JPG/PNG. Lewati jika tidak ada.</div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-semibold">Status <span class="text-asterisk">*</span></label>
                        <select name="status" class="form-select">
                            <option value="aktif">Aktif (Bisa Login)</option>
                            <option value="nonaktif">Nonaktif (Akses Ditutup)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-2">
                    <button type="submit" class="btn fw-semibold w-100" style="background: #e6451a; color: white;">
                        💾 Simpan Data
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