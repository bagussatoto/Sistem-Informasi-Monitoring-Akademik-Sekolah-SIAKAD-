<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn = require_session_npsn('../');
$id   = isset($_GET['id']) ? clean_str($_GET['id'], 50) : '';

if ($id === '') {
    abort_alert('ID Nilai tidak valid!', '../data_nilai_siswa.php');
}

$ok = db_execute($conn, "DELETE FROM tb_nilai_akademik WHERE id_nilai = ? AND npsn = ?", "ss", [$id, $npsn]);

if ($ok) {
    catat_log($conn, 'HAPUS', 'Nilai Akademik', 'Menghapus data nilai ID: ' . $id);
    abort_alert('Data Berhasil Dihapus', '../data_nilai_siswa.php');
} else {
    abort_alert('Data Gagal Dihapus', '../data_nilai_siswa.php');
}
?>
