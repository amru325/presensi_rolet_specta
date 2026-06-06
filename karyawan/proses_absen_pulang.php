<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";

$id_karyawan = $_SESSION['karyawan']['id'];
$tanggal = date('Y-m-d');
$jam_pulang = date('H:i:s');

// ==========================================
// 1. PENGATURAN GEOFENCING (GANTI DENGAN LOKASI CAFE ANDA)
// ==========================================
$cafe_lat = -6.804815;  // GANTI INI
$cafe_lng = 110.840759; // GANTI INI
$radius_maksimal = 50;  // Jarak maksimal dalam meter

// Fungsi Haversine
function hitungJarak($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * asin(sqrt($a));
    return $earth_radius * $c;
}

$pegawai_lat = isset($_POST['latitude']) ? $_POST['latitude'] : '';
$pegawai_lng = isset($_POST['longitude']) ? $_POST['longitude'] : '';

if (empty($pegawai_lat) || empty($pegawai_lng)) {
    die("<script>alert('❌ Gagal! Koordinat lokasi GPS tidak ditemukan. Pastikan Anda mengizinkan akses lokasi.'); window.history.back();</script>");
}

$jarak_aktual = round(hitungJarak($cafe_lat, $cafe_lng, $pegawai_lat, $pegawai_lng));

// ==========================================
// 2. LOGIKA KETERANGAN & TOLERANSI JARAK
// ==========================================
// Ambil keterangan masuk sebelumnya agar tidak tertimpa
$cek_absen = mysqli_query($koneksi, "SELECT keterangan FROM absensi WHERE id_karyawan='$id_karyawan' AND tanggal='$tanggal'");
$data_absen = mysqli_fetch_assoc($cek_absen);
$keterangan_lama = isset($data_absen['keterangan']) ? $data_absen['keterangan'] : '';

$keterangan_pulang = isset($_POST['keterangan_pulang']) ? $_POST['keterangan_pulang'] : '';
$status_lokasi = "";

// Jika di luar radius, buat catatan sistem (TANPA die/blokir)
if ($jarak_aktual > $radius_maksimal) {
    $status_lokasi = " [SISTEM: Pulang di LUAR ZONA ($jarak_aktual meter)]";
}

// Gabungkan keterangan lama dengan keterangan pulang yang baru
$keterangan_update = $keterangan_lama;
if (!empty($keterangan_pulang) || !empty($status_lokasi)) {
    $keterangan_update .= " | Pulang: " . $keterangan_pulang . $status_lokasi;
}

// ==========================================
// 3. PROSES UPLOAD FOTO & UPDATE DB
// ==========================================
// Di frontend yang baru, kita menggunakan name="foto_pulang". 
// Kode ini mengecek keduanya (foto_pulang atau foto) agar aman.
$nama_input_file = isset($_FILES['foto_pulang']) ? 'foto_pulang' : 'foto';

/* CEK ADA FILE ATAU TIDAK */
if(isset($_FILES[$nama_input_file]) && $_FILES[$nama_input_file]['error'] == 0){

    $nama_asli = $_FILES[$nama_input_file]['name'];
    $nama_bersih = str_replace(' ', '_', $nama_asli); // hilangkan spasi
    $nama_file = time() . "_pulang_" . $nama_bersih;
    $tmp = $_FILES[$nama_input_file]['tmp_name'];
    $folder = "../uploads/absen/".$nama_file;

    move_uploaded_file($tmp, $folder);

    $update = mysqli_query($koneksi, "
        UPDATE absensi 
        SET jam_pulang='$jam_pulang',
            foto_pulang='$nama_file',
            keterangan='$keterangan_update'
        WHERE id_karyawan='$id_karyawan'
        AND tanggal='$tanggal'
    ");

} else {

    $update = mysqli_query($koneksi, "
        UPDATE absensi 
        SET jam_pulang='$jam_pulang',
            keterangan='$keterangan_update'
        WHERE id_karyawan='$id_karyawan'
        AND tanggal='$tanggal'
    ");

}

// ==========================================
// 4. RESPON BERHASIL/GAGAL
// ==========================================
if ($update) {
    if ($jarak_aktual > $radius_maksimal) {
        // Tampilkan peringatan jika pulang di luar zona
        echo "<script>
            alert('✅ Absen pulang berhasil! (Tercatat: Anda berada $jarak_aktual meter di luar area cafe)');
            window.location='dashboard.php';
        </script>";
    } else {
        // Normal jika di dalam zona
        echo "<script>
            alert('✅ Absen pulang berhasil!');
            window.location='dashboard.php';
        </script>";
    }
} else {
    echo "<script>alert('❌ Gagal absen pulang'); window.history.back();</script>";
}
?>