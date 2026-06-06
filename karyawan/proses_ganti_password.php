<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";

$id = $_SESSION['karyawan']['id'];

$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
$konfirmasi    = $_POST['konfirmasi'];

$q = mysqli_query($koneksi, "SELECT password FROM karyawan WHERE id_karyawan='$id'");
$data = mysqli_fetch_assoc($q);

/* CEK PASSWORD LAMA */
if (!password_verify($password_lama, $data['password'])) {
    echo "<script>
        alert('Password lama salah!');
        window.location='ganti_password.php';
    </script>";
    exit;
}

/* CEK KONFIRMASI */
if ($password_baru != $konfirmasi) {
    echo "<script>
        alert('Konfirmasi password tidak cocok!');
        window.location='ganti_password.php';
    </script>";
    exit;
}

/* HASH PASSWORD BARU */
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

/* UPDATE PASSWORD */
$update = mysqli_query($koneksi, "
    UPDATE karyawan SET password='$hash' WHERE id_karyawan='$id'
");

if ($update) {
    echo "<script>
        alert('Password berhasil diubah!');
        window.location='profil.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal mengubah password!');
        window.location='ganti_password.php';
    </script>";
}
