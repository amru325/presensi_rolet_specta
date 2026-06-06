<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";

// ==========================================
// 1. PENGATURAN GEOFENCING (GANTI DENGAN LOKASI CAFE ANDA)
// ==========================================
// Buka Google Maps, klik kanan pada lokasi Cafe, lalu copy Latitude dan Longitude-nya.
$cafe_lat = -6.504384856235443;  // GANTI INI
$cafe_lng = 110.90425189999999; // GANTI INI
$radius_maksimal = 700000;  // Jarak maksimal dalam satuan Meter

// Fungsi Haversine untuk menghitung jarak
function hitungJarak($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371000; // Radius Bumi dalam meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    
    $a = sin($dLat/2) * sin($dLat/2) + 
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
         
    $c = 2 * asin(sqrt($a));
    return $earth_radius * $c;
}

// Menangkap koordinat dari form absen
$pegawai_lat = isset($_POST['latitude']) ? $_POST['latitude'] : '';
$pegawai_lng = isset($_POST['longitude']) ? $_POST['longitude'] : '';

// Validasi apakah GPS aktif dan data terkirim
if (empty($pegawai_lat) || empty($pegawai_lng)) {
    die("<script>alert('❌ Gagal! Koordinat lokasi tidak ditemukan. Pastikan GPS aktif.'); window.history.back();</script>");
}

// Hitung jarak pegawai dengan cafe
$jarak_aktual = hitungJarak($cafe_lat, $cafe_lng, $pegawai_lat, $pegawai_lng);

// Jika jarak lebih dari 50 meter, hentikan proses absen
if ($jarak_aktual > $radius_maksimal) {
    $jarak_bulat = round($jarak_aktual);
    die("<script>alert('❌ Gagal Absen! Anda berada di luar jangkauan (Jarak: $jarak_bulat meter dari Cafe).'); window.history.back();</script>");
}

$id_karyawan = $_SESSION['karyawan']['id'];
$tanggal = date("Y-m-d");
$jam_masuk = date("H:i:s");
$shift = $_POST['shift'];
$keterangan_manual = $_POST['keterangan']; // Teks yang diketik manual oleh karyawan
$status = "hadir";

// A. Tentukan Jam Batas Masuk berdasarkan Shift
$batas_masuk = "00:00:00";
if ($shift == 'pagi') {
    $batas_masuk = "09:00:00";
} elseif ($shift == 'middle') {
    $batas_masuk = "12:00:00";
} elseif ($shift == 'sore') {
    $batas_masuk = "15:00:00";
}

$keterangan_sistem = "";

// B. Cek apakah jam saat ini melewati batas masuk
// (Menggunakan fungsi strtotime untuk mengubah format jam menjadi detik)
if (strtotime($jam_masuk) > strtotime($batas_masuk)) {
    
    // Hitung selisih waktu
    $selisih_detik = strtotime($jam_masuk) - strtotime($batas_masuk);
    
    $jam_telat = floor($selisih_detik / 3600);
    $menit_telat = floor(($selisih_detik % 3600) / 60);
    
    // Rangkai teks keterlambatan
    $teks_telat = "";
    if ($jam_telat > 0) { 
        $teks_telat .= "$jam_telat Jam "; 
    }
    if ($menit_telat > 0) { 
        $teks_telat .= "$menit_telat Menit"; 
    }
    if ($jam_telat == 0 && $menit_telat == 0) { 
        $teks_telat = "Kurang dari 1 Menit"; 
    }

    $keterangan_sistem = "[SISTEM: Terlambat $teks_telat]";
}

// C. Gabungkan keterangan manual dan sistem
$keterangan_final = trim($keterangan_manual);
if (!empty($keterangan_sistem)) {
    if (!empty($keterangan_final)) {
        // Jika karyawan ngetik manual DAN terlambat
        $keterangan_final .= " | " . $keterangan_sistem;
    } else {
        // Jika form keterangan dikosongkan tapi dia terlambat
        $keterangan_final = $keterangan_sistem;
    }
}


// ==========================================
// 3. CEK DATABASE DAN UPLOAD FOTO
// ==========================================
$cek = mysqli_query($koneksi, "
    SELECT id_absensi FROM absensi
    WHERE id_karyawan='$id_karyawan'
    AND tanggal='$tanggal'
");

if (mysqli_num_rows($cek) > 0) {
    die("<script>alert('❌ Kamu sudah absen hari ini'); window.history.back();</script>");
}

$folder = "../uploads/absen/";
$nama_file = time() . "_" . uniqid() . ".jpg";
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp, $folder . $nama_file);

// Simpan ke DB dengan $keterangan_final yang sudah diproses
$query = mysqli_query($koneksi, "
    INSERT INTO absensi
    (id_karyawan, tanggal, shift, jam_masuk, foto_masuk, status, keterangan)
    VALUES
    ('$id_karyawan', '$tanggal', '$shift', '$jam_masuk', '$nama_file', '$status', '$keterangan_final')
");

if ($query) {
    $jarak_bulat = round($jarak_aktual);
    echo "<script>
        alert('✅ Absen masuk berhasil! Jarak Anda: $jarak_bulat meter.');
        window.location='dashboard.php';
    </script>";
} else {
    echo "<script>alert('❌ Absen gagal tersimpan di database.'); window.history.back();</script>";
}
?>