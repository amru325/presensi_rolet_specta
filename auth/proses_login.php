<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];


// ============ CEK ADMIN DULU =============

$q_admin = mysqli_query($koneksi,
    "SELECT * FROM admin WHERE username='$username'"
);

$admin = mysqli_fetch_array($q_admin);

if($admin){

    if(password_verify($password, $admin['password'])){

        $_SESSION['admin'] = [
            'id' => $admin['id_admin'],
            'username' => $admin['username']
        ];

        echo "<script>
            alert('Login Admin Berhasil');
            window.location='../admin/dashboard.php';
        </script>";

        exit;
    }
}

// ============ CEK KARYAWAN =============

$q_karyawan = mysqli_query($koneksi,
    "SELECT * FROM karyawan WHERE username='$username'"
);

$karyawan = mysqli_fetch_array($q_karyawan);

if($karyawan){

    if(password_verify($password, $karyawan['password'])){

        // 🔥 INI YANG PENTING — simpan sebagai ARRAY
        $_SESSION['karyawan'] = [
            'id'       => $karyawan['id_karyawan'],
            'nama'     => $karyawan['nama'],
            'username' => $karyawan['username'],
            'foto'     => $karyawan['foto']   // ← INI WAJIB!
        ];

        echo "<script>
            alert('Login Karyawan Berhasil');
            window.location='../karyawan/dashboard.php';
        </script>";

        exit;
    }
}

// ============ JIKA SEMUA GAGAL =============

echo "<script>
    alert('Username atau Password salah!');
    window.location='login.php';
</script>";

?>
