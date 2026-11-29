<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

$npsn = require_session_npsn('../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    abort_alert('Metode permintaan tidak valid.', '../data_administrasi.php');
}

$missing = validate_required_fields($_POST, ['nama_siswa', 'nama_tagihan', 'nominal_tagihan', 'nominal_pembayaran', 'tanggal_pembayaran']);
if (!empty($missing)) {
    abort_alert('Validasi Gagal: Mohon lengkapi seluruh kolom pembayaran (' . implode(', ', $missing) . ').', '../form_pembayaran.php');
}

$nama_siswa         = clean_str($_POST['nama_siswa'], 100);
$nama_tagihan       = clean_str($_POST['nama_tagihan'], 100);
$tanggal_pembayaran = clean_str($_POST['tanggal_pembayaran'], 30);

$data_siswa   = db_fetch_one($conn, "SELECT nipd FROM tb_siswa WHERE nama_siswa = ? AND npsn = ?", "ss", [$nama_siswa, $npsn]);
$data_tagihan = db_fetch_one($conn, "SELECT id_tagihan FROM tb_tagihan WHERE nama_tagihan = ? AND npsn = ?", "ss", [$nama_tagihan, $npsn]);

if (!$data_siswa || !$data_tagihan) {
    abort_alert('Validasi Gagal: Data Siswa atau Tagihan tidak ditemukan.', '../form_pembayaran.php');
}

$id_tagihan    = $data_tagihan['id_tagihan'];
$nipd          = $data_siswa['nipd'];
$id_pembayaran = $id_tagihan . $nipd;

$kode12 = (int)preg_replace('/[^0-9]/', '', $_POST['nominal_tagihan']);
$kode22 = (int)preg_replace('/[^0-9]/', '', $_POST['nominal_pembayaran']);

if ($kode22 <= 0) {
    abort_alert('Validasi Gagal: Nominal pembayaran harus lebih besar dari Rp 0.', '../form_pembayaran.php');
}

$hasil      = $kode12 - $kode22;
$keterangan = ($hasil <= 0) ? "Lunas" : (string)$hasil;

$ok = db_execute(
    $conn,
    "INSERT INTO tb_pembayaran (id_pembayaran, id_tagihan, nipd, nominal_pembayaran, tanggal_pembayaran, keterangan_bayar, npsn) VALUES (?, ?, ?, ?, ?, ?, ?)",
    "sssisss",
    [$id_pembayaran, $id_tagihan, $nipd, $kode22, $tanggal_pembayaran, $keterangan, $npsn]
);

if ($ok) {
    catat_log($conn, 'TAMBAH', 'Keuangan & SPP', "Input pembayaran tagihan '$nama_tagihan' untuk siswa $nama_siswa (NIPD: $nipd) sebesar Rp. " . number_format($kode22, 0, ',', '.'));
    abort_alert('Data Pembayaran Berhasil Ditambahkan', '../data_administrasi.php');
} else {
    abort_alert('Gagal menyimpan pembayaran (kemungkinan tagihan siswa ini sudah dibayar).', '../data_administrasi.php');
}
?>
