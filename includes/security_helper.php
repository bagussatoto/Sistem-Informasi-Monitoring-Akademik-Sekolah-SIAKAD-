<?php
/**
 * ============================================================
 * Helper Keamanan, Validasi Input & Prepared Statements — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ------------------------------------------------------------
 * Fitur:
 *   - Wrapper MySQLi Prepared Statements (anti SQL Injection)
 *   - Sanitasi & validasi panjang/tipe data server-side
 *   - Validasi upload gambar ketat (ekstensi, ukuran, & MIME/getimagesize)
 *   - Proteksi sesi & respons alert aman (anti XSS)
 * ============================================================
 */

if (!function_exists('clean_str')) {
    /**
     * Membersihkan input string dari null-bytes, spasi berlebih, dan membatasi panjang.
     */
    function clean_str($value, $max_len = 255) {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }
        $str = str_replace("\0", '', trim((string)$value));
        if ($max_len > 0 && strlen($str) > $max_len) {
            $str = substr($str, 0, $max_len);
        }
        return $str;
    }
}

if (!function_exists('validate_required_fields')) {
    /**
     * Memastikan seluruh key wajib ada dan tidak kosong pada array sumber ($_POST / $_GET).
     * Mengembalikan array berisi nama field yang kosong/hilang.
     */
    function validate_required_fields($source, $fields) {
        $missing = [];
        foreach ($fields as $field) {
            if (!isset($source[$field]) || trim((string)$source[$field]) === '') {
                $missing[] = $field;
            }
        }
        return $missing;
    }
}

if (!function_exists('validate_int_range')) {
    /**
     * Memvalidasi angka dalam rentang minimum dan maksimum yang diizinkan.
     */
    function validate_int_range($value, $min, $max) {
        if (!is_numeric($value)) {
            return false;
        }
        $num = (float)$value;
        return ($num >= $min && $num <= $max);
    }
}

if (!function_exists('validate_image_upload')) {
    /**
     * Validasi unggahan gambar secara ketat:
     * 1. Cek error upload PHP
     * 2. Cek batas ukuran (default 2 MB)
     * 3. Cek ekstensi whitelist (jpg, jpeg, png)
     * 4. Cek MIME type asli dengan finfo / getimagesize (mencegah upload shell PHP)
     *
     * @return array ['ok' => bool, 'error' => string, 'ext' => string]
     */
    function validate_image_upload($file, $max_size = 2097152) {
        if (!isset($file) || !isset($file['error'])) {
            return ['ok' => false, 'error' => 'Berkas tidak ditemukan.', 'ext' => ''];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Terjadi kesalahan saat mengunggah berkas (Kode: ' . $file['error'] . ').', 'ext' => ''];
        }
        if ($file['size'] <= 0 || $file['size'] > $max_size) {
            $mb = round($max_size / 1048576, 1);
            return ['ok' => false, 'error' => "Ukuran file maksimal adalah {$mb} MB.", 'ext' => ''];
        }

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            return ['ok' => false, 'error' => 'Format file tidak diizinkan. Hanya diperbolehkan JPG, JPEG, atau PNG.', 'ext' => ''];
        }

        // Verifikasi konten gambar asli
        $img_info = @getimagesize($file['tmp_name']);
        if ($img_info === false) {
            return ['ok' => false, 'error' => 'Berkas bukan gambar yang valid atau rusak.', 'ext' => ''];
        }
        $allowed_mimes = ['image/jpeg', 'image/png'];
        if (!in_array($img_info['mime'], $allowed_mimes, true)) {
            return ['ok' => false, 'error' => 'Tipe MIME gambar tidak valid.', 'ext' => ''];
        }

        return ['ok' => true, 'error' => '', 'ext' => $ext];
    }
}

if (!function_exists('db_fetch_one')) {
    /**
     * Mengambil 1 baris data secara aman menggunakan MySQLi Prepared Statement.
     */
    function db_fetch_one($conn, $sql, $types = '', $params = []) {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return null;
        }
        if ($types !== '' && !empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
        return $row;
    }
}

if (!function_exists('db_execute')) {
    /**
     * Menjalankan query INSERT / UPDATE / DELETE secara aman menggunakan Prepared Statement.
     */
    function db_execute($conn, $sql, $types = '', $params = []) {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return false;
        }
        if ($types !== '' && !empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $ok;
    }
}

if (!function_exists('abort_alert')) {
    /**
     * Menampilkan alert JavaScript yang aman (bebas XSS via json_encode) dan mengalihkan halaman.
     */
    function abort_alert($message, $redirect_url) {
        $msg_js = json_encode((string)$message);
        $url_js = json_encode((string)$redirect_url);
        echo "<script>alert($msg_js); window.location = $url_js;</script>";
        exit;
    }
}

if (!function_exists('require_session_npsn')) {
    /**
     * Memastikan pengguna memiliki sesi NPSN yang sah sebelum memproses request.
     */
    function require_session_npsn($redirect = '../../') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['npsn'])) {
            abort_alert('Sesi Anda telah berakhir. Silakan login kembali.', $redirect);
        }
        return $_SESSION['npsn'];
    }
}
?>
