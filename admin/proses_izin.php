<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";

// Amankan input dari URL
$id = mysqli_real_escape_string($koneksi, $_GET['id'] ?? '');
$aksi = mysqli_real_escape_string($koneksi, $_GET['aksi'] ?? '');

if (!$id || !$aksi) {
    echo "<script>alert('❌ Permintaan tidak valid!'); window.location='izin.php';</script>";
    exit;
}

// Tentukan status berdasarkan aksi
if ($aksi == 'terima') {
    $status = 'disetujui';
    $pesan = '✅ Izin berhasil DISETUJUI!';
} elseif ($aksi == 'tolak') {
    $status = 'ditolak';
    $pesan = '❌ Izin telah DITOLAK!';
} else {
    echo "<script>alert('❌ Aksi tidak dikenali!'); window.location='izin.php';</script>";
    exit;
}

// Update status di database
$query = mysqli_query($koneksi, "UPDATE izin SET status='$status' WHERE id_izin='$id'");

if ($query) {
    echo "<script>
        alert('$pesan');
        window.location.href = 'izin.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Terjadi kesalahan saat memproses data.');
        window.history.back();
    </script>";
}
?>