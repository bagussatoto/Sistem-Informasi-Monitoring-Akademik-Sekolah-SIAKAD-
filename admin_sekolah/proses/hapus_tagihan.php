<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn       = require_session_npsn('../');
$id_tagihan = isset($_GET['id']) ? clean_str($_GET['id'], 50) : '';

if ($id_tagihan === '') {
    abort_alert('ID Tagihan tidak valid!', '../data_tagihan.php');
}

$ok = db_execute($conn, "DELETE FROM tb_tagihan WHERE id_tagihan = ? AND npsn = ?", "ss", [$id_tagihan, $npsn]);

if ($ok) {
    catat_log($conn, 'HAPUS', 'Keuangan & SPP', 'Menghapus master tagihan ID: ' . $id_tagihan);
    abort_alert('Data Berhasil Dihapus', '../data_tagihan.php');
} else {
    abort_alert('Data Gagal Dihapus', '../data_tagihan.php');
}
?>
