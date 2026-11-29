<?php
/**
 * ============================================================
 * Helper Pencatatan Log Aktivitas & Audit Trail — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ============================================================
 */

if (!function_exists('ensure_audit_table')) {
    /**
     * Memastikan tabel tb_log_aktivitas tersedia di database.
     */
    function ensure_audit_table($conn) {
        static $checked = false;
        if ($checked || !$conn) {
            return;
        }
        $sql = "CREATE TABLE IF NOT EXISTS `tb_log_aktivitas` (
            `id_log` INT(11) NOT NULL AUTO_INCREMENT,
            `npsn` INT(10) NULL DEFAULT NULL,
            `user_id` VARCHAR(50) NOT NULL,
            `nama_user` VARCHAR(100) NOT NULL,
            `role` VARCHAR(50) NOT NULL,
            `aksi` VARCHAR(50) NOT NULL,
            `modul` VARCHAR(100) NOT NULL,
            `keterangan` TEXT NULL,
            `ip_address` VARCHAR(45) NULL DEFAULT NULL,
            `user_agent` VARCHAR(255) NULL DEFAULT NULL,
            `waktu` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id_log`),
            INDEX `idx_log_npsn` (`npsn`),
            INDEX `idx_log_aksi` (`aksi`),
            INDEX `idx_log_waktu` (`waktu`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        @mysqli_query($conn, $sql);
        $checked = true;
    }
}

if (!function_exists('get_client_ip')) {
    /**
     * Mengambil alamat IP asli klien secara aman.
     */
    function get_client_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        }
        return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
    }
}

if (!function_exists('catat_log')) {
    /**
     * Mencatat aktivitas pengguna ke tabel tb_log_aktivitas.
     *
     * @param mysqli      $conn        Koneksi MySQLi
     * @param string      $aksi        Jenis aksi (LOGIN, LOGIN_GAGAL, TAMBAH, EDIT, HAPUS, CETAK, BACKUP)
     * @param string      $modul       Nama modul (misal: Data Siswa, Nilai Akademik, Backup Database)
     * @param string      $keterangan  Deskripsi detail aktivitas
     * @param string|null $user_id     Opsional: override ID pengguna
     * @param string|null $nama_user   Opsional: override nama pengguna
     * @param string|null $role        Opsional: override peran pengguna
     * @param int|null    $npsn        Opsional: override NPSN sekolah
     */
    function catat_log($conn, $aksi, $modul, $keterangan, $user_id = null, $nama_user = null, $role = null, $npsn = null) {
        if (!$conn) {
            return false;
        }

        ensure_audit_table($conn);

        // Deteksi otomatis dari session jika parameter opsional tidak diisi
        if ($user_id === null) {
            if (!empty($_SESSION['kode_guru'])) {
                $user_id = $_SESSION['kode_guru'];
            } elseif (!empty($_SESSION['nipd'])) {
                $user_id = $_SESSION['nipd'];
            } elseif (!empty($_SESSION['npsn'])) {
                $user_id = $_SESSION['npsn'];
            } elseif (!empty($_SESSION['nama_login'])) {
                $user_id = $_SESSION['nama_login'];
            } else {
                $user_id = 'SYSTEM';
            }
        }

        if ($nama_user === null) {
            if (!empty($_SESSION['nama_login'])) {
                $nama_user = $_SESSION['nama_login'];
            } elseif (!empty($_SESSION['nama_sekolah'])) {
                $nama_user = $_SESSION['nama_sekolah'];
            } else {
                $nama_user = $user_id;
            }
        }

        if ($role === null) {
            if (!empty($_SESSION['role_login'])) {
                $role = $_SESSION['role_login'];
            } elseif (!empty($_SESSION['kode_guru'])) {
                $role = 'Guru / Staf';
            } elseif (!empty($_SESSION['nipd'])) {
                $role = 'Siswa / Wali Murid';
            } elseif (!empty($_SESSION['npsn'])) {
                $role = 'Admin Sekolah';
            } elseif (!empty($_SESSION['data_foto'])) {
                $role = 'Admin Utama';
            } else {
                $role = 'Pengguna';
            }
        }

        if ($npsn === null && !empty($_SESSION['npsn'])) {
            $npsn = $_SESSION['npsn'];
        }

        $ip_address = substr(get_client_ip(), 0, 45);
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 250) : 'Unknown';

        $npsn_val   = ($npsn !== null && $npsn !== '') ? "'" . mysqli_real_escape_string($conn, $npsn) . "'" : "NULL";
        $uid_safe   = mysqli_real_escape_string($conn, $user_id);
        $nama_safe  = mysqli_real_escape_string($conn, $nama_user);
        $role_safe  = mysqli_real_escape_string($conn, $role);
        $aksi_safe  = mysqli_real_escape_string($conn, strtoupper($aksi));
        $modul_safe = mysqli_real_escape_string($conn, $modul);
        $ket_safe   = mysqli_real_escape_string($conn, $keterangan);
        $ip_safe    = mysqli_real_escape_string($conn, $ip_address);
        $ua_safe    = mysqli_real_escape_string($conn, $user_agent);

        $query = "INSERT INTO `tb_log_aktivitas` 
                  (`npsn`, `user_id`, `nama_user`, `role`, `aksi`, `modul`, `keterangan`, `ip_address`, `user_agent`) 
                  VALUES 
                  ($npsn_val, '$uid_safe', '$nama_safe', '$role_safe', '$aksi_safe', '$modul_safe', '$ket_safe', '$ip_safe', '$ua_safe')";

        return @mysqli_query($conn, $query);
    }
}
?>
