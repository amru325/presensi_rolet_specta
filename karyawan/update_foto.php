<?php
require_once "../config/session_karyawan.php";
require_once "../config/koneksi.php";

$id = $_SESSION['karyawan']['id'];

if(isset($_FILES['foto'])){
    $folder = "../uploads/karyawan/";

    // pastikan folder ada
    if(!is_dir($folder)){
        mkdir($folder, 0777, true);
    }

    $nama_file = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/karyawan/".$nama_file);

    mysqli_query($koneksi, "UPDATE karyawan SET foto='$nama_file' WHERE id_karyawan='$id'"); 

    // update ke database
    $update = mysqli_query($koneksi, "
        UPDATE karyawan SET foto='$nama_file' WHERE id_karyawan='$id'
    ");

    if($update){
        echo "<script>
            alert('Foto profil berhasil diupdate');
            window.location='profil.php';
        </script>";
    } else {
        echo "Gagal update foto";
    }
}
