<?php
require_once "../config/session_admin.php";
require_once "../config/koneksi.php";

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$id_karyawan = $_GET['id_karyawan'] ?? '';

$where = "WHERE MONTH(absensi.tanggal)='$bulan' AND YEAR(absensi.tanggal)='$tahun'";

if ($id_karyawan != '') {
    $where .= " AND absensi.id_karyawan='$id_karyawan'";
}

$query = mysqli_query($koneksi, "
    SELECT absensi.*, karyawan.nama 
    FROM absensi 
    JOIN karyawan ON absensi.id_karyawan = karyawan.id_karyawan
    $where
    ORDER BY absensi.tanggal ASC, karyawan.nama ASC
");

$filename = "laporan_presensi_{$bulan}_{$tahun}.csv";

/* HEADER AGAR TERBACA SEBAGAI FILE EXCEL/CSV */
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

// Menambahkan BOM (Byte Order Mark) agar karakter spasi/simbol terbaca rapi di Microsoft Excel
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

/* HEADER KOLOM EXCEL */
fputcsv($output, [
    'No',
    'Nama Karyawan',
    'Tanggal',
    'Shift',
    'Jam Masuk',
    'Jam Pulang',
    'Status Kehadiran',
    'Keterangan / Pelanggaran'
]);

$no = 1;
while ($row = mysqli_fetch_assoc($query)) {
    fputcsv($output, [
        $no++,
        $row['nama'],
        date('d/m/Y', strtotime($row['tanggal'])),
        ucfirst($row['shift']),
        $row['jam_masuk'] ?? '-',
        $row['jam_pulang'] ?? '-',
        ucfirst($row['status']),
        $row['keterangan'] ?? '-'
    ]);
}

fclose($output);
exit;
?>