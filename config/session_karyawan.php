<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['karyawan'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
