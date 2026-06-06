<?php
require_once "../config/session_karyawan.php";
include "header.php";
?>

<style>
/* Konsistensi Desain dengan Absen Pulang */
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
                <h4 class="fw-bold text-dark mb-1">🕒 Absen Masuk</h4>
                <p class="text-muted mb-0">Pastikan wajah terlihat jelas dan GPS aktif.</p>
            </div>

            <form action="proses_absen_masuk.php" method="POST" enctype="multipart/form-data" id="formAbsen">
                
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <!-- Pilih Shift -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Jadwal Shift</label>
                    <select name="shift" class="form-select" required>
                        <option value="">-- Pilih Shift Anda --</option>
                        <option value="pagi">Pagi (09.00 - 16.00)</option>
                        <option value="middle">Middle (12.00 - 19.00)</option>
                        <option value="sore">Sore (15.00 - 22.00)</option>
                    </select>
                </div>

                <!-- Area Kamera -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Bukti Kehadiran <span class="text-danger">*</span></label>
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

                    <input type="file" id="inputFoto" name="foto" accept="image/jpeg" hidden required>
                </div>

                <!-- Keterangan -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Keterangan <span class="text-muted fw-normal">(Opsional)</span></label>
                    <textarea class="form-control" name="keterangan" rows="2" placeholder="Contoh: Datang lebih awal untuk persiapan..."></textarea>
                </div>

                <!-- Tombol Submit -->
                <button type="button" id="btn-submit-absen" class="btn fw-semibold w-100 py-2 mb-2" style="background: #111; color: white;" onclick="prosesAbsen()">
                    ✅ Konfirmasi Absen Masuk
                </button>

                <!-- Tombol Batal -->
                <a href="dashboard.php" class="btn btn-outline-secondary fw-semibold w-100 py-2">
                    Batal & Kembali
                </a>

            </form>
            
        </div>
    </div>
</div>

<script>
let videoStream = document.getElementById("kamera-stream");
let previewImg = document.getElementById("preview");
let inputFoto = document.getElementById("inputFoto");
let btnAmbil = document.getElementById("btn-ambil");
let btnUlang = document.getElementById("btn-ulang");
let streamTrack = null;

// 1. OTOMATIS BUKA KAMERA SAAT HALAMAN DIMUAT
function mulaiKamera() {
    // Meminta akses kamera depan (user)
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
    .then(function(stream){
        videoStream.srcObject = stream;
        streamTrack = stream.getTracks()[0];
    })
    .catch(function(err){
        alert("❌ Gagal mengakses kamera! Harap izinkan akses kamera di browser Anda.");
    });
}
mulaiKamera();

// 2. FUNGSI MENGAMBIL FOTO DARI VIDEO STREAM
function ambilFoto() {
    let canvas = document.createElement("canvas");
    canvas.width = videoStream.videoWidth;
    canvas.height = videoStream.videoHeight;
    
    let ctx = canvas.getContext("2d");
    ctx.drawImage(videoStream, 0, 0, canvas.width, canvas.height);
    
    canvas.toBlob(function(blob){
        // Masukkan blob ke input type file
        let file = new File([blob], "live_absen_" + Date.now() + ".jpg", {type:"image/jpeg"});
        let dt = new DataTransfer();
        dt.items.add(file);
        inputFoto.files = dt.files;

        // Tampilkan hasil foto, sembunyikan video
        previewImg.src = URL.createObjectURL(blob);
        previewImg.style.display = "block";
        videoStream.style.display = "none";

        // Ganti tombol
        btnAmbil.style.display = "none";
        btnUlang.style.display = "block";
    }, "image/jpeg");
}

// 3. FUNGSI MENGULANG FOTO
function ulangiFoto() {
    inputFoto.value = ""; // Kosongkan input
    previewImg.style.display = "none";
    videoStream.style.display = "block";
    
    btnAmbil.style.display = "block";
    btnUlang.style.display = "none";
}

// 4. FUNGSI SUBMIT & AMBIL LOKASI GPS
function prosesAbsen() {
    // Validasi foto
    if(inputFoto.files.length === 0){
        alert("⚠️ Harap ambil foto wajah Anda terlebih dahulu!");
        return false;
    }

    // Validasi shift
    let shiftVal = document.querySelector('select[name="shift"]').value;
    if(shiftVal === ""){
        alert("⚠️ Silakan pilih jadwal shift Anda!");
        return false;
    }

    // Mengambil Lokasi GPS
    if (navigator.geolocation) {
        // Tampilkan teks loading pada tombol agar user tahu sistem sedang mencari sinyal
        let btnSubmit = document.getElementById('btn-submit-absen');
        let textAsli = btnSubmit.innerHTML;
        btnSubmit.innerHTML = "Mencari Lokasi GPS... ⏳";
        btnSubmit.disabled = true;

        navigator.geolocation.getCurrentPosition(
            function(position) {
                // Masukkan koordinat ke input tersembunyi
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                
                // Submit form secara otomatis ke PHP
                document.getElementById('formAbsen').submit();
            },
            function(error) {
                alert("❌ Akses Lokasi Ditolak atau Sinyal GPS Lemah. Pastikan GPS HP aktif dan izinkan browser mengakses lokasi.");
                btnSubmit.innerHTML = textAsli;
                btnSubmit.disabled = false;
            },
            { enableHighAccuracy: true, timeout: 10000 } // Memaksa akurasi tinggi
        );
    } else {
        alert("❌ Browser Anda tidak mendukung fitur lokasi (GPS).");
    }
}
</script>