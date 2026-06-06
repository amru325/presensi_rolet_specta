<?php
require_once "../config/session_karyawan.php";
include "header.php";
?>

<style>
.izin-wrap {
    margin-top: 40px;
    margin-bottom: 50px;
}

/* Desain Card Konsisten */
.izin-card {
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
}

.icon-header {
    font-size: 45px;
    line-height: 1;
    margin-bottom: 10px;
    display: inline-block;
}

/* Kustomisasi Form Control */
.form-label {
    font-weight: 600;
    color: #444;
    font-size: 14px;
}

.form-select, .form-control {
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 14px;
}

.form-select:focus, .form-control:focus {
    border-color: #0984e3;
    box-shadow: 0 0 0 0.25rem rgba(9, 132, 227, 0.15);
}

.btn-group-custom {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.btn-custom {
    padding: 10px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 15px;
}
</style>

<div class="container izin-wrap">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="izin-card">
                
                <div class="text-center mb-4">
                    <span class="icon-header">📝</span>
                    <h4 class="fw-bold mb-1">Form Pengajuan Izin</h4>
                    <p class="text-secondary small">Isi formulir di bawah ini untuk mengajukan ketidakhadiran</p>
                </div>

                <form action="proses_izin.php" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Alasan Izin <span class="text-danger">*</span></label>
                        <select name="keterangan" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Alasan --</option>
                            <option value="Sakit">🤒 Sakit</option>
                            <option value="Keperluan Pribadi">👤 Keperluan Pribadi</option>
                            <option value="Izin Lainnya">📋 Izin Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Periksa ke dokter gigi, ada acara keluarga mendadak..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bukti (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/jpeg, image/png">
                        <div class="form-text mt-2 text-muted" style="font-size: 12px;">
                            Dapat berupa foto surat dokter atau bukti pendukung lainnya. Format: JPG/PNG.
                        </div>
                    </div>

                    <div class="btn-group-custom">
                        <button type="submit" class="btn btn-primary btn-custom w-100">
                            📤 Kirim Izin
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-custom w-100 text-decoration-none text-center">
                            ❌ Batal
                        </a>
                    </div>

                </form>

            </div> </div>
    </div>
</div>

</body>
</html>