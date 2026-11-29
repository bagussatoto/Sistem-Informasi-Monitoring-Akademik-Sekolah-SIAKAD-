<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn = require_session_npsn('../');
$id   = isset($_GET['id']) ? clean_str($_GET['id'], 20) : '';

if ($id === '') {
    abort_alert('ID Siswa tidak valid!', '../data_siswa.php');
}

$ok = db_execute($conn, "DELETE FROM tb_siswa WHERE nipd = ? AND npsn = ?", "ss", [$id, $npsn]);

if ($ok) {
    catat_log($conn, 'HAPUS', 'Data Siswa', 'Menghapus data siswa NIPD: ' . $id);
    abort_alert('Data Berhasil Dihapus', '../data_siswa.php');
} else {
    abort_alert('Data Gagal Dihapus, Data Sedang Digunakan', '../data_siswa.php');
}
?>
