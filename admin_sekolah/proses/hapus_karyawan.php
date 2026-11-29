<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn = require_session_npsn('../');
$id   = isset($_GET['id']) ? clean_str($_GET['id'], 20) : '';

if ($id === '') {
    abort_alert('Kode Guru/Karyawan tidak valid!', '../data_karyawan.php');
}

$ok = db_execute($conn, "DELETE FROM tb_karyawan WHERE kode_guru = ? AND npsn = ?", "ss", [$id, $npsn]);

if ($ok) {
    catat_log($conn, 'HAPUS', 'Data Karyawan', 'Menghapus data karyawan/guru Kode: ' . $id);
    abort_alert('Data Berhasil Dihapus', '../data_karyawan.php');
} else {
    abort_alert('Data Gagal Dihapus', '../data_karyawan.php');
}
?>
