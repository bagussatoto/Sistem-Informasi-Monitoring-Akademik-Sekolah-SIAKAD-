<?php
include_once("proses/koneksi.php");
include_once(__DIR__ . "/../includes/excel_helper.php");

$npsn = require_session_npsn('../');
$type = isset($_GET['type']) ? $_GET['type'] : 'siswa';
render_excel_export($conn, $npsn, $type, ['siswa', 'nilai', 'absensi', 'pembayaran', 'karyawan']);
?>
