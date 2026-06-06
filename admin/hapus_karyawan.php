<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";

// Amankan ID dari URL
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');

if (!$id) {
    echo "<script>
        alert('❌ ID tidak valid!');
        window.location='karyawan.php';
    </script>";
    exit;
}

/* CEK DULU ADA GA DATANYA */
$cek = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan='$id'");
if (mysqli_num_rows($cek) == 0) {
    echo "<script>
        alert('❌ Data tidak ditemukan!');
        window.location='karyawan.php';
    </script>";
    exit;
}

$data = mysqli_fetch_assoc($cek);

/* HAPUS DATA KARYAWAN DARI DATABASE */
$hapus = mysqli_query($koneksi, "DELETE FROM karyawan WHERE id_karyawan='$id'");

if ($hapus) {
    /* OPSIONAL: HAPUS FOTO DARI FOLDER HANYA JIKA HAPUS DATABASE BERHASIL */
    if (!empty($data['foto']) && file_exists("../uploads/karyawan/" . $data['foto'])) {
        unlink("../uploads/karyawan/" . $data['foto']);
    }

    echo "<script>
        alert('✅ Data karyawan berhasil dihapus!');
        window.location='karyawan.php';
    </script>";
} else {
    // Jika gagal, kemungkinan karena ada relasi ke tabel absensi/izin (Foreign Key Constraint)
    echo "<script>
        alert('❌ Gagal menghapus karyawan! Kemungkinan masih ada riwayat absensi/izin yang terkait dengan karyawan ini.');
        window.location='karyawan.php';
    </script>";
}
?>