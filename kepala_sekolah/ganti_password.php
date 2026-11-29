<?php
include_once("proses/koneksi.php");
include_once("../includes/password_helper.php");
include_once("../includes/ganti_password_page.php");
session_start();
if (empty($_SESSION['kode_guru'])) {
    header("location:../");
    exit;
}
$avatar = !empty($_SESSION['foto']) ? '../admin_sekolah/asset/foto/guru/' . $_SESSION['foto'] : 'asset/img/logomi.png';
render_ganti_password_page($conn, 'kepala_sekolah', 'Kepala Sekolah', $avatar);
