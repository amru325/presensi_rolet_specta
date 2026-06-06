<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "UPDATE karyawan SET status='nonaktif' WHERE id_karyawan='$id'");

if($query){
    echo "<script>
            alert('Karyawan berhasil dinonaktifkan');
            window.location='karyawan.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menonaktifkan karyawan');
            history.back();
          </script>";
}
