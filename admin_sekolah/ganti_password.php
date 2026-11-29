<?php
include_once("proses/koneksi.php");
include_once("../includes/password_helper.php");
include_once("../includes/ganti_password_page.php");
session_start();
if (empty($_SESSION['npsn'])) {
    header("location:../");
    exit;
}
$avatar = !empty($_SESSION['foto']) ? 'asset/foto/sekolah/' . $_SESSION['foto'] : 'asset/img/logomi.png';
render_ganti_password_page($conn, 'admin_sekolah', 'Admin Sekolah', $avatar);
