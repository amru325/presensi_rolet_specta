<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";

$id_karyawan = $_SESSION['karyawan']['id'];
$tanggal = date('Y-m-d');
$jenis = $_POST['keterangan']; // sakit / izin / lainnya
$alasan = $_POST['catatan'] ?? null;

// CEK SUDAH IZIN HARI INI ATAU BELUM
$cek = mysqli_query($koneksi, "
    SELECT id_izin FROM izin
    WHERE id_karyawan='$id_karyawan'
    AND tanggal='$tanggal'
");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('⚠ Kamu sudah mengajukan izin hari ini!');
        window.location='izin.php';
    </script>";
    exit;
}

/* UPLOAD FOTO BUKTI */
$nama_file = null;
if (!empty($_FILES['foto']['name'])) {
    $folder = "../uploads/izin/";

    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nama_file = time() . "_izin." . $ext;

    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, $folder . $nama_file);
}

/* SIMPAN KE TABEL IZIN */
$query = mysqli_query($koneksi, "
    INSERT INTO izin 
    (id_karyawan, tanggal, jenis, alasan, foto_bukti, status)
    VALUES
    ('$id_karyawan', '$tanggal', '$jenis', '$alasan', '$nama_file', 'pending')
");

if ($query) {
    echo "<script>
        alert('Pengajuan izin berhasil dikirim');
        window.location='dashboard.php';
    </script>";
} else {
    echo "❌ Gagal mengirim izin";
}
