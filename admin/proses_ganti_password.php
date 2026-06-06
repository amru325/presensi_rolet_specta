<?php
require_once "../config/koneksi.php";
require_once "../config/session_admin.php";

/* AMBIL USERNAME DARI SESSION */
$username = $_SESSION['admin']['username'] ?? null;

if (!$username) {
    die("Session admin tidak valid");
}

$password_lama = $_POST['password_lama'];
$password_baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi_password'];

/* VALIDASI PASSWORD */
$regex = "/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/";

if (!preg_match($regex, $password_baru)) {
    die("❌ Password baru tidak memenuhi aturan");
}

if ($password_baru !== $konfirmasi) {
    die("❌ Konfirmasi password tidak cocok");
}

/* AMBIL PASSWORD LAMA */
$q = mysqli_query($koneksi,
    "SELECT password FROM admin WHERE username='$username'"
);

$admin = mysqli_fetch_assoc($q);

if (!$admin) {
    die("Admin tidak ditemukan");
}

if (!password_verify($password_lama, $admin['password'])) {
    die("❌ Password lama salah");
}

/* UPDATE PASSWORD */
$password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

mysqli_query($koneksi,
    "UPDATE admin SET password='$password_hash'
     WHERE username='$username'"
);

echo "<script>
alert('Password berhasil diganti');
window.location='dashboard.php';
</script>";
