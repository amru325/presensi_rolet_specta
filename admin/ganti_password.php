<?php
require_once "../config/session_admin.php";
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
    max-width: 500px; /* Form ganti password dibikin agak kecil agar proporsional di tengah */
    margin: 0 auto;
}

.form-label {
    font-size: 14px;
    color: #334155;
}

.form-control {
    padding: 10px 15px;
    font-size: 14.5px;
    border: 1px solid #cbd5e1;
}

.form-control:focus {
    border-color: #e6451a;
    box-shadow: 0 0 0 0.2rem rgba(230, 69, 26, 0.15);
}

/* Tombol Mata (Show/Hide Password) */
.password-toggle {
    cursor: pointer;
    background: #f8f9fa;
    border: 1px solid #cbd5e1;
    border-left: none;
    color: #64748b;
    transition: 0.2s;
}

.password-toggle:hover {
    background: #e2e8f0;
}
</style>

<div class="admin-content" id="mainContent">
    <div class="card card-form">
        <div class="card-body p-4 p-md-5">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">🔐 Ganti Password</h4>
                <p class="text-muted" style="font-size: 14px;">Pastikan password baru Anda kuat dan aman.</p>
            </div>

            <!-- Kotak Peringatan Error JS (Dibuat sembunyi by default dengan d-none) -->
            <div id="errorMsg" class="alert alert-danger d-none p-2 mb-3 text-center" style="font-size: 13.5px; font-weight: 500;"></div>

            <form method="POST" action="proses_ganti_password.php" onsubmit="return validasi()">
                
                <!-- Password Lama -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control rounded-3" placeholder="Masukkan password saat ini" required>
                </div>

                <!-- Password Baru -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="pw_baru" name="password_baru" class="form-control border-end-0 rounded-start-3" placeholder="Masukkan password baru" required>
                        <span class="input-group-text password-toggle rounded-end-3" onclick="togglePw('pw_baru')" title="Lihat/Sembunyikan">👁️</span>
                    </div>
                    <div class="form-text" style="font-size: 12px; color: #64748b;">
                        * Minimal 8 karakter, 1 huruf kapital, 1 angka, dan 1 simbol.
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="pw_konfirm" name="konfirmasi_password" class="form-control border-end-0 rounded-start-3" placeholder="Ketik ulang password baru" required>
                        <span class="input-group-text password-toggle rounded-end-3" onclick="togglePw('pw_konfirm')" title="Lihat/Sembunyikan">👁️</span>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <button type="submit" class="btn fw-semibold w-100 rounded-3 py-2" style="background: #e6451a; color: white;">
                    Simpan Password Baru
                </button>

            </form>
            
        </div>
    </div>
</div>

<script>
// Fungsi untuk buka-tutup mata (Show/Hide Password)
function togglePw(id) {
    const inputElement = document.getElementById(id);
    if (inputElement.type === "password") {
        inputElement.type = "text";
    } else {
        inputElement.type = "password";
    }
}

// Fungsi validasi keamanan password sebelum dikirim ke PHP
function validasi() {
    const pw = document.getElementById('pw_baru').value;
    const konfirm = document.getElementById('pw_konfirm').value;
    const errorBox = document.getElementById('errorMsg');
    
    // Regex: Min 8 char, 1 Uppercase, 1 Number, 1 Symbol
    const regex = /^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    if (!regex.test(pw)) {
        errorBox.innerHTML = "❌ Password gagal disimpan! Harap ikuti aturan pembuatan password.";
        errorBox.classList.remove('d-none');
        return false; // Cegah form terkirim
    }

    if (pw !== konfirm) {
        errorBox.innerHTML = "❌ Konfirmasi password tidak cocok dengan password baru.";
        errorBox.classList.remove('d-none');
        return false; // Cegah form terkirim
    }

    // Jika aman, sembunyikan kotak merah dan kirim form
    errorBox.classList.add('d-none');
    return true;
}
</script>

</body>
</html>