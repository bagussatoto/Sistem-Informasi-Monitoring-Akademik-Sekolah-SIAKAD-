<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn = require_session_npsn('../');
$id   = isset($_GET['id']) ? clean_str($_GET['id'], 50) : '';

if ($id === '') {
    abort_alert('ID Pembayaran tidak valid!', '../data_administrasi.php');
}

$ok = db_execute($conn, "DELETE FROM tb_pembayaran WHERE id_pembayaran = ? AND npsn = ?", "ss", [$id, $npsn]);

if ($ok) {
    catat_log($conn, 'HAPUS', 'Keuangan & SPP', 'Menghapus transaksi pembayaran ID: ' . $id);
    abort_alert('Data Berhasil Dihapus', '../data_administrasi.php');
} else {
    abort_alert('Data Gagal Dihapus', '../data_administrasi.php');
}
?>
