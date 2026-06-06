<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";
include "header.php";

$id_karyawan = $_SESSION['karyawan']['id'];
$tanggal = date('Y-m-d');
$jam_pulang = date('H:i:s');

$cek = mysqli_query($koneksi, "
    SELECT * FROM absensi 
    WHERE id_karyawan='$id_karyawan' 
    AND tanggal='$tanggal'
");
?>

<style>
.absen-wrap {
    margin-top: 40px;
    margin-bottom: 50px;
}

.card-absen {
    max-width: 450px;
    margin: 0 auto;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
}

.preview-box {
    text-align: center;
    margin: 15px 0;
    position: relative;
}

#kamera-stream, #preview {
    width: 100%;
    max-height: 300px;
    border-radius: 12px;
    background: #111;
    object-fit: cover;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.btn-kamera {
    background: #0984e3;
    color: white;
    transition: 0.3s;
}

.btn-kamera:hover {
    background: #076bb8;
    color: white;
}

.btn-ulang {
    background: #e17055;
    color: white;
    display: none;
    transition: 0.3s;
}

.btn-ulang:hover {
    background: #c96249;
    color: white;
}
</style>

<div class="container absen-wrap">
    <div class="card card-absen">
        <div class="card-body p-4 p-md-5">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark mb-1">🕔 Absen Pulang</h4>
                <p class="text-muted mb-0">Jam Sekarang: <span class="fw-bold text-dark"><?= $jam_pulang ?></span></p>
            </div>

            <?php if(mysqli_num_rows($cek) == 0): ?>
                
                <!-- KONDISI 1: Belum Absen Masuk -->
                <div class="alert alert-danger text-center fw-semibold mb-4">
                    ❌ Kamu belum melakukan absen masuk hari ini!
                </div>
                <a href="dashboard.php" class="btn btn-outline-secondary fw-semibold w-100 py-2">
                    ⬅ Kembali ke Dashboard
                </a>

            <?php else: 
                $data = mysqli_fetch_assoc($cek);
                if($data['jam_pulang'] != NULL): ?>
                
                <!-- KONDISI 2: Sudah Absen Pulang -->
                <div class="alert alert-warning text-center fw-semibold text-dark mb-4">
                    ⚠️ Kamu sudah melakukan absen pulang hari ini. Selamat beristirahat!
                </div>
                <a href="dashboard.php" class="btn btn-outline-secondary fw-semibold w-100 py-2">
                    ⬅ Kembali ke Dashboard
                </a>

            <?php else: ?>

                <!-- KONDISI 3: Form Absen Pulang -->
                <form action="proses_absen_pulang.php" method="POST" enctype="multipart/form-data" id="formAbsen">
                    
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <label class="form-label fw-bold">Foto Kepulangan (Wajib Live)</label>
                    <div class="preview-box">
                        <video id="kamera-stream" autoplay playsinline></video>
                        <img id="preview" style="display:none;">
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-kamera fw-semibold w-100 py-2" id="btn-ambil" onclick="ambilFoto()">
                            📸 Ambil Foto
                        </button>
                        <button type="button" class="btn btn-ulang fw-semibold w-100 py-2" id="btn-ulang" onclick="ulangiFoto()">
                            🔄 Ulangi Foto
                        </button>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea class="form-control" name="keterangan_pulang" rows="2" placeholder="Contoh: Pulang telat karena lembur..."></textarea>
                    </div>

                    <input type="file" id="inputFoto" name="foto_pulang" accept="image/jpeg" hidden required>

                    <button type="button" class="btn fw-semibold w-100 py-2 mb-2" style="background: #222; color: white;" onclick="prosesAbsen()">
                        ✅ Konfirmasi Absen Pulang
                    </button>

                    <!-- Tombol Kembali jika Batal Absen -->
                    <a href="dashboard.php" class="btn btn-outline-secondary fw-semibold w-100 py-2">
                        Batal & Kembali
                    </a>

                </form>

            <?php endif; endif; ?>

        </div>
    </div>
</div>

<script>
let videoStream = document.getElementById("kamera-stream");
let previewImg = document.getElementById("preview");
let inputFoto = document.getElementById("inputFoto");
let btnAmbil = document.getElementById("btn-ambil");
let btnUlang = document.getElementById("btn-ulang");

// 1. OTOMATIS BUKA KAMERA
function mulaiKamera() {
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
    .then(function(stream){
        videoStream.srcObject = stream;
    })
    .catch(function(err){
        alert("Gagal mengakses kamera! Pastikan izin kamera aktif.");
    });
}

// Menjalankan fungsi kamera jika halaman berada dalam form absen
if (videoStream) {
    mulaiKamera();
}

// 2. FUNGSI AMBIL FOTO
function ambilFoto() {
    let canvas = document.createElement("canvas");
    canvas.width = videoStream.videoWidth;
    canvas.height = videoStream.videoHeight;
    
    let ctx = canvas.getContext("2d");
    ctx.drawImage(videoStream, 0, 0, canvas.width, canvas.height);
    
    canvas.toBlob(function(blob){
        let file = new File([blob], "pulang_live_" + Date.now() + ".jpg", {type:"image/jpeg"});
        let dt = new DataTransfer();
        dt.items.add(file);
        inputFoto.files = dt.files;

        previewImg.src = URL.createObjectURL(blob);
        previewImg.style.display = "block";
        videoStream.style.display = "none";

        btnAmbil.style.display = "none";
        btnUlang.style.display = "block";
    }, "image/jpeg");
}

// 3. FUNGSI ULANGI FOTO
function ulangiFoto() {
    inputFoto.value = ""; 
    previewImg.style.display = "none";
    videoStream.style.display = "block";
    
    btnAmbil.style.display = "block";
    btnUlang.style.display = "none";
}

// 4. VALIDASI FOTO & AMBIL GPS SEBELUM SUBMIT
function prosesAbsen() {
    // Validasi apakah foto sudah diambil
    if(inputFoto.files.length === 0){
        alert("Foto pulang belum diambil ya Faesa 😠");
        return false;
    }

    if (navigator.geolocation) {
        let btnSubmit = document.querySelector('.btn[onclick="prosesAbsen()"]');
        let textAsli = btnSubmit.innerHTML;
        btnSubmit.innerHTML = "Mencari Lokasi... ⏳";
        btnSubmit.disabled = true;

        navigator.geolocation.getCurrentPosition(
            function(position) {
                // Set titik koordinat
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                
                // Submit form
                document.getElementById('formAbsen').submit();
            },
            function(error) {
                alert("Akses Lokasi Ditolak! Pastikan GPS aktif untuk memproses kepulangan.");
                btnSubmit.innerHTML = textAsli;
                btnSubmit.disabled = false;
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    } else {
        alert("Browser Anda tidak mendukung fitur lokasi (GPS).");
    }
}
</script>