<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";


$nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
$username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
$password = trim($_POST['password']);
$jabatan  = mysqli_real_escape_string($koneksi, trim($_POST['jabatan']));
$shift    = !empty($_POST['shift']) ? $_POST['shift'] : NULL;
$status   = $_POST['status'];


$cek_user = mysqli_query($koneksi, "SELECT id_karyawan FROM karyawan WHERE username='$username'");
if (mysqli_num_rows($cek_user) > 0) {
    die("<script>alert('❌ Gagal: Username tersebut sudah digunakan karyawan lain!'); window.history.back();</script>");
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);


$nama_foto = NULL;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    
    $folder_tujuan = "../uploads/karyawan/";
    
    // Pastikan folder tersedia
    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0755, true);
    }

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    
    // Validasi Ekstensi (Keamanan Dasar)
    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        // Nama unik biar ga tabrakan
        $nama_foto = time() . "_" . uniqid() . "." . $ext;
        
        move_uploaded_file($_FILES['foto']['tmp_name'], $folder_tujuan . $nama_foto);
    } else {
        die("<script>alert('❌ Gagal: Format foto harus JPG, JPEG, atau PNG.'); window.history.back();</script>");
    }
}


$query = mysqli_query($koneksi, "
    INSERT INTO karyawan 
    (nama, username, password, jabatan, shift, foto, status) 
    VALUES 
    ('$nama', '$username', '$password_hash', '$jabatan', '$shift', '$nama_foto', '$status')
");

if ($query) {
    echo "<script>
        alert('✅ Karyawan berhasil ditambahkan!');
        window.location.href = 'karyawan.php';
    </script>";
} else {
    echo "<script>alert('❌ Gagal menyimpan data ke database.'); window.history.back();</script>";
}
?>