<?php 
include_once("koneksi.php");
include_once(__DIR__ . "/../../includes/security_helper.php");
include_once(__DIR__ . "/../../includes/audit_helper.php");

session_start();
session_unset();
session_destroy();
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    abort_alert('Metode permintaan tidak valid.', '../../');
}

$kode         = isset($_POST['no_id']) ? clean_str($_POST['no_id'], 50) : '';
$raw_password = isset($_POST['password']) ? (string)$_POST['password'] : '';

if ($kode === '' || $raw_password === '' || strlen($raw_password) > 128) {
    abort_alert('Mohon isi ID Pengguna dan Kata Sandi dengan benar!', '../../');
}

/**
 * Verifikasi kata sandi dengan dukungan multi-layer:
 * 1. BCRYPT (Standar keamanan modern)
 * 2. MD5 32-karakter (Backward-compatibility sistem lama)
 * 3. MD5 20-karakter (Truncated hash dari skema lama tb_siswa)
 * 4. Plain-text (Kompatibilitas data demo basis data awal)
 * 
 * Jika autentikasi berhasil melalui layer lama, otomatis re-hash ke BCRYPT via Prepared Statement.
 * Penulis: Bagus Budi Satoto (Web Developer) | Email: bagusbudi1308@gmail.com
 */
function verify_and_rehash($raw_password, $stored_hash, $update_callback = null) {
    if (empty($stored_hash)) {
        return false;
    }
    if (password_verify($raw_password, $stored_hash)) {
        if (password_needs_rehash($stored_hash, PASSWORD_BCRYPT) && is_callable($update_callback)) {
            $new_hash = password_hash($raw_password, PASSWORD_BCRYPT);
            call_user_func($update_callback, $new_hash);
        }
        return true;
    }
    if (md5($raw_password) === $stored_hash || substr(md5($raw_password), 0, 20) === $stored_hash || $raw_password === $stored_hash) {
        if (is_callable($update_callback)) {
            $new_hash = password_hash($raw_password, PASSWORD_BCRYPT);
            call_user_func($update_callback, $new_hash);
        }
        return true;
    }
    return false;
}

// 1. Verifikasi Admin Sekolah (tb_sekolah) dengan Prepared Statement
$data_sekolah = db_fetch_one($conn, "SELECT * FROM tb_sekolah WHERE npsn = ?", "s", [$kode]);
if ($data_sekolah) {
    if (verify_and_rehash($raw_password, $data_sekolah['password'], function($new_hash) use ($conn, $data_sekolah) {
        db_execute($conn, "UPDATE tb_sekolah SET password = ? WHERE npsn = ?", "ss", [$new_hash, $data_sekolah['npsn']]);
    })) {
        session_regenerate_id(true);
        $_SESSION['npsn'] = $kode;
        $_SESSION['nama_login'] = $data_sekolah['nama_sekolah'];
        $_SESSION['role_login'] = 'Admin Sekolah';
        catat_log($conn, 'LOGIN', 'Autentikasi', 'Login berhasil ke portal Admin Sekolah (' . $data_sekolah['nama_sekolah'] . ')', $kode, $data_sekolah['nama_sekolah'], 'Admin Sekolah', $kode);
        abort_alert('Login Berhasil', '../');
    }
}

// 2. Verifikasi Karyawan (Kepala Sekolah, BK, Tata Usaha, Wali Kelas) dengan Prepared Statement
$data_karyawan = db_fetch_one($conn, "SELECT * FROM tb_karyawan WHERE kode_guru = ?", "s", [$kode]);
if ($data_karyawan) {
    if (verify_and_rehash($raw_password, $data_karyawan['password'], function($new_hash) use ($conn, $data_karyawan) {
        db_execute($conn, "UPDATE tb_karyawan SET password = ? WHERE kode_guru = ?", "ss", [$new_hash, $data_karyawan['kode_guru']]);
    })) {
        session_regenerate_id(true);
        $_SESSION['kode_guru'] = $kode;
        $_SESSION['nama_login'] = $data_karyawan['nama_karyawan'];
        $_SESSION['npsn']  = $data_karyawan['npsn'];

        $role = $data_karyawan['status_kepegawaian'];
        $_SESSION['role_login'] = $role;
        catat_log($conn, 'LOGIN', 'Autentikasi', 'Login berhasil ke portal ' . $role . ' oleh ' . $data_karyawan['nama_karyawan'], $kode, $data_karyawan['nama_karyawan'], $role, $data_karyawan['npsn']);

        if ($role == "Kepala Sekolah") {
            abort_alert('Login Berhasil', '../../kepala_sekolah');
        } elseif ($role == "BK") {
            abort_alert('Login Berhasil', '../../bk/');
        } elseif ($role == "Tata Usaha") {
            abort_alert('Login Berhasil', '../../tata_usaha/');
        } elseif ($role == "Wali Kelas") {
            abort_alert('Login Berhasil', '../../wali_kelas/');
        } else {
            abort_alert('Login Berhasil', '../../');
        }
    }
}

// 3. Verifikasi Siswa / Wali Murid (tb_siswa) dengan Prepared Statement
$data_siswa = db_fetch_one($conn, "SELECT * FROM tb_siswa WHERE nipd = ?", "s", [$kode]);
if ($data_siswa) {
    // Cek password wali murid
    if (verify_and_rehash($raw_password, $data_siswa['password_wali'], function($new_hash) use ($conn, $data_siswa) {
        db_execute($conn, "UPDATE tb_siswa SET password_wali = ? WHERE nipd = ?", "ss", [$new_hash, $data_siswa['nipd']]);
    })) {
        session_regenerate_id(true);
        $_SESSION['nipd'] = $data_siswa['nipd'];
        $_SESSION['nama_login'] = $data_siswa['nama_siswa'];
        $_SESSION['npsn']  = $data_siswa['npsn'];
        $_SESSION['role_login'] = 'Wali Murid';
        catat_log($conn, 'LOGIN', 'Autentikasi', 'Login berhasil ke portal Wali Murid siswa: ' . $data_siswa['nama_siswa'], $data_siswa['nipd'], 'Wali dari ' . $data_siswa['nama_siswa'], 'Wali Murid', $data_siswa['npsn']);
        header("location:../../wali_murid/");
        exit;
    }

    // Cek password siswa mandiri
    if (verify_and_rehash($raw_password, $data_siswa['password_siswa'], function($new_hash) use ($conn, $data_siswa) {
        db_execute($conn, "UPDATE tb_siswa SET password_siswa = ? WHERE nipd = ?", "ss", [$new_hash, $data_siswa['nipd']]);
    })) {
        session_regenerate_id(true);
        $_SESSION['nipd'] = $data_siswa['nipd'];
        $_SESSION['nama_login'] = $data_siswa['nama_siswa'];
        $_SESSION['npsn']  = $data_siswa['npsn'];
        $_SESSION['role_login'] = 'Siswa';
        catat_log($conn, 'LOGIN', 'Autentikasi', 'Login berhasil ke portal Siswa oleh ' . $data_siswa['nama_siswa'], $data_siswa['nipd'], $data_siswa['nama_siswa'], 'Siswa', $data_siswa['npsn']);
        header("location:../../siswa/");
        exit;
    }
}

// 4. Verifikasi Administrator Utama (tb_admin) dengan Prepared Statement
$data_admin = db_fetch_one($conn, "SELECT * FROM tb_admin WHERE nama_admin = ?", "s", [$kode]);
if ($data_admin) {
    if (verify_and_rehash($raw_password, $data_admin['password'], function($new_hash) use ($conn, $data_admin) {
        db_execute($conn, "UPDATE tb_admin SET password = ? WHERE id_admin = ?", "ss", [$new_hash, $data_admin['id_admin']]);
    })) {
        session_regenerate_id(true);
        $_SESSION['nama_login'] = $data_admin['nama_admin'];
        $_SESSION['data_foto']  = $data_admin['foto'];
        $_SESSION['role_login'] = 'Admin Utama';
        catat_log($conn, 'LOGIN', 'Autentikasi', 'Login berhasil ke portal Admin Utama', $data_admin['nama_admin'], $data_admin['nama_admin'], 'Admin Utama', null);
        header("location:../../admin_utama/");
        exit;
    }
}

// Jika autentikasi gagal
catat_log($conn, 'LOGIN_GAGAL', 'Autentikasi', 'Percobaan login gagal dengan ID Pengguna: ' . $kode, $kode, 'Tidak Dikenal', 'Guest', null);
abort_alert('Login Gagal, ID Pengguna atau Password Tidak Sesuai!', '../../');
?>
