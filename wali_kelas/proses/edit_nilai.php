<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn = require_session_npsn('../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    abort_alert('Metode permintaan tidak valid.', '../form_nilai_siswa.php');
}

$id    = isset($_GET['id']) ? clean_str($_GET['id'], 50) : '';
$nilai = isset($_POST['nilai']) ? trim($_POST['nilai']) : '';

if ($id === '') {
    abort_alert('ID Nilai tidak valid!', '../form_nilai_siswa.php');
}

if (!validate_int_range($nilai, 0, 100)) {
    abort_alert('Validasi Gagal: Nilai harus berupa angka antara 0 sampai 100!', '../form_nilai_siswa.php');
}

$nilai_num = (float)$nilai;
if ($nilai_num >= 88 && $nilai_num <= 100) {
    $bobot = 'A';
} elseif ($nilai_num >= 74 && $nilai_num < 88) {
    $bobot = 'B';
} elseif ($nilai_num >= 60 && $nilai_num < 74) {
    $bobot = 'C';
} else {
    $bobot = 'D';
}

$ok = db_execute(
    $conn,
    "UPDATE tb_nilai_akademik SET nilai = ?, bobot = ? WHERE id_nilai = ? AND npsn = ?",
    "dsss",
    [$nilai_num, $bobot, $id, $npsn]
);

if ($ok) {
    catat_log($conn, 'EDIT', 'Nilai Akademik', "Memperbarui nilai ID $id menjadi $nilai_num (Predikat: $bobot)");
    abort_alert('Data Nilai Berhasil Diperbarui', '../form_nilai_siswa.php');
} else {
    abort_alert('Gagal memperbarui nilai.', '../form_nilai_siswa.php');
}
?>
