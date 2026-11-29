<?php
/**
 * ============================================================
 * Helper Ganti Password Mandiri (Multi-Role) — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ------------------------------------------------------------
 * Fitur:
 *   - Mendukung seluruh 8 peran pengguna (Admin Utama, Admin Sekolah,
 *     Kepala Sekolah, BK, Tata Usaha, Wali Kelas, Siswa, Wali Murid)
 *   - Verifikasi password lama (BCRYPT, MD5, MD5-20, maupun legacy)
 *   - Hashing password baru menggunakan BCRYPT (PASSWORD_BCRYPT)
 *   - Validasi panjang minimal 6 karakter & konfirmasi password
 *   - Terintegrasi dengan Audit Trail (catat_log) & Prepared Statements
 * ============================================================
 */

include_once(__DIR__ . "/security_helper.php");
include_once(__DIR__ . "/audit_helper.php");

if (!function_exists('verify_legacy_or_bcrypt')) {
    function verify_legacy_or_bcrypt($raw_password, $stored_hash) {
        if (empty($stored_hash)) {
            return false;
        }
        if (password_verify($raw_password, $stored_hash)) {
            return true;
        }
        if (md5($raw_password) === $stored_hash || substr(md5($raw_password), 0, 20) === $stored_hash || $raw_password === $stored_hash) {
            return true;
        }
        return false;
    }
}

if (!function_exists('resolve_current_account')) {
    /**
     * Mengidentifikasi akun pengguna aktif dari $_SESSION dan $portal_hint.
     */
    function resolve_current_account($portal_hint = '') {
        $role = isset($_SESSION['role_login']) ? trim((string)$_SESSION['role_login']) : '';
        $npsn = isset($_SESSION['npsn']) ? (string)$_SESSION['npsn'] : null;

        if ($portal_hint === 'admin_utama' || $role === 'Admin Utama') {
            $nama = isset($_SESSION['nama_login']) ? (string)$_SESSION['nama_login'] : '';
            if ($nama === '') return null;
            return [
                'role'      => 'Admin Utama',
                'table'     => 'tb_admin',
                'col_pass'  => 'password',
                'col_id'    => 'nama_admin',
                'id_val'    => $nama,
                'nama_user' => $nama,
                'npsn'      => null,
            ];
        }

        if ($portal_hint === 'admin_sekolah' || $role === 'Admin Sekolah') {
            if (!$npsn) return null;
            return [
                'role'      => 'Admin Sekolah',
                'table'     => 'tb_sekolah',
                'col_pass'  => 'password',
                'col_id'    => 'npsn',
                'id_val'    => $npsn,
                'nama_user' => $_SESSION['nama_login'] ?? ('NPSN ' . $npsn),
                'npsn'      => $npsn,
            ];
        }

        if (in_array($portal_hint, ['kepala_sekolah', 'bk', 'tata_usaha', 'wali_kelas'], true) ||
            in_array($role, ['Kepala Sekolah', 'BK', 'Tata Usaha', 'Wali Kelas'], true)) {
            $kode_guru = isset($_SESSION['kode_guru']) ? (string)$_SESSION['kode_guru'] : '';
            if ($kode_guru === '') return null;
            return [
                'role'      => $role !== '' ? $role : ucwords(str_replace('_', ' ', $portal_hint)),
                'table'     => 'tb_karyawan',
                'col_pass'  => 'password',
                'col_id'    => 'kode_guru',
                'id_val'    => $kode_guru,
                'nama_user' => $_SESSION['nama_login'] ?? $kode_guru,
                'npsn'      => $npsn,
            ];
        }

        if ($portal_hint === 'wali_murid' || $role === 'Wali Murid') {
            $nipd = isset($_SESSION['nipd']) ? (string)$_SESSION['nipd'] : '';
            if ($nipd === '') return null;
            return [
                'role'      => 'Wali Murid',
                'table'     => 'tb_siswa',
                'col_pass'  => 'password_wali',
                'col_id'    => 'nipd',
                'id_val'    => $nipd,
                'nama_user' => 'Wali dari ' . ($_SESSION['nama_login'] ?? $nipd),
                'npsn'      => $npsn,
            ];
        }

        if ($portal_hint === 'siswa' || $role === 'Siswa') {
            $nipd = isset($_SESSION['nipd']) ? (string)$_SESSION['nipd'] : '';
            if ($nipd === '') return null;
            return [
                'role'      => 'Siswa',
                'table'     => 'tb_siswa',
                'col_pass'  => 'password_siswa',
                'col_id'    => 'nipd',
                'id_val'    => $nipd,
                'nama_user' => $_SESSION['nama_login'] ?? $nipd,
                'npsn'      => $npsn,
            ];
        }

        return null;
    }
}

if (!function_exists('handle_change_password')) {
    /**
     * Memproses POST form ganti password dan mengembalikan status hasil.
     *
     * @return array|null ['ok' => bool, 'message' => string] atau null jika bukan POST.
     */
    function handle_change_password($conn, $portal_hint = '') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }

        $account = resolve_current_account($portal_hint);
        if (!$account) {
            return ['ok' => false, 'message' => 'Sesi pengguna tidak valid atau telah berakhir. Silakan login ulang.'];
        }

        $old_pass     = isset($_POST['old_password']) ? (string)$_POST['old_password'] : '';
        $new_pass     = isset($_POST['new_password']) ? (string)$_POST['new_password'] : '';
        $confirm_pass = isset($_POST['confirm_password']) ? (string)$_POST['confirm_password'] : '';

        if ($old_pass === '' || $new_pass === '' || $confirm_pass === '') {
            return ['ok' => false, 'message' => 'Semua kolom kata sandi wajib diisi.'];
        }
        if (strlen($new_pass) < 6) {
            return ['ok' => false, 'message' => 'Kata sandi baru minimal harus terdiri dari 6 karakter.'];
        }
        if (strlen($new_pass) > 128) {
            return ['ok' => false, 'message' => 'Kata sandi baru maksimal 128 karakter.'];
        }
        if ($new_pass !== $confirm_pass) {
            return ['ok' => false, 'message' => 'Konfirmasi kata sandi baru tidak cocok.'];
        }
        if ($old_pass === $new_pass) {
            return ['ok' => false, 'message' => 'Kata sandi baru tidak boleh sama dengan kata sandi lama.'];
        }

        // Ambil hash saat ini menggunakan Prepared Statement
        $sql_select = "SELECT {$account['col_pass']} AS current_hash FROM {$account['table']} WHERE {$account['col_id']} = ?";
        $row = db_fetch_one($conn, $sql_select, "s", [$account['id_val']]);
        if (!$row) {
            return ['ok' => false, 'message' => 'Data akun tidak ditemukan di database.'];
        }

        if (!verify_legacy_or_bcrypt($old_pass, $row['current_hash'])) {
            catat_log(
                $conn,
                'GAGAL',
                'Ganti Password',
                'Gagal mengganti password karena password lama tidak sesuai.',
                $account['id_val'],
                $account['nama_user'],
                $account['role'],
                $account['npsn']
            );
            return ['ok' => false, 'message' => 'Kata sandi lama yang Anda masukkan salah.'];
        }

        $new_hash = password_hash($new_pass, PASSWORD_BCRYPT);
        $sql_update = "UPDATE {$account['table']} SET {$account['col_pass']} = ? WHERE {$account['col_id']} = ?";
        $updated = db_execute($conn, $sql_update, "ss", [$new_hash, $account['id_val']]);

        if (!$updated) {
            return ['ok' => false, 'message' => 'Terjadi kesalahan sistem saat memperbarui kata sandi.'];
        }

        catat_log(
            $conn,
            'UPDATE',
            'Ganti Password',
            'Pengguna berhasil memperbarui kata sandi secara mandiri (BCRYPT).',
            $account['id_val'],
            $account['nama_user'],
            $account['role'],
            $account['npsn']
        );

        return ['ok' => true, 'message' => 'Kata sandi Anda berhasil diperbarui dengan enkripsi BCRYPT.'];
    }
}

if (!function_exists('render_change_password_card')) {
    /**
     * Merender UI form Ganti Password Mandiri berbasis Bootstrap 3.
     */
    function render_change_password_card($result = null, $portal_label = '') {
        $nama = htmlspecialchars($_SESSION['nama_login'] ?? ($_SESSION['nama_sekolah'] ?? 'Pengguna'), ENT_QUOTES, 'UTF-8');
        $role = htmlspecialchars($_SESSION['role_login'] ?? $portal_label, ENT_QUOTES, 'UTF-8');
        ?>
        <div class="col-md-8 col-md-offset-2 col-sm-12" style="margin-top:20px;">
          <div class="panel" style="border-radius:6px; box-shadow:0 2px 10px rgba(0,0,0,0.08);">
            <div class="panel-heading bg-white" style="border-bottom:1px solid #eee; padding:16px 24px;">
              <h4 style="margin:0; font-weight:600; color:#2c3e50;">
                <span class="fa fa-key text-primary" style="margin-right:8px;"></span>
                Ganti Kata Sandi Mandiri
              </h4>
              <small class="text-muted">Akun aktif: <strong><?php echo $nama; ?></strong> (<?php echo $role; ?>)</small>
            </div>
            <div class="panel-body" style="padding:24px;">
              <?php if ($result !== null): ?>
                <div class="alert <?php echo $result['ok'] ? 'alert-success' : 'alert-danger'; ?> alert-dismissible" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  <span class="fa <?php echo $result['ok'] ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></span>
                  <?php echo htmlspecialchars($result['message'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
              <?php endif; ?>

              <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                  <label for="old_password">Kata Sandi Lama <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Masukkan kata sandi saat ini" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="new_password">Kata Sandi Baru <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-key"></i></span>
                    <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" maxlength="128" placeholder="Minimal 6 karakter" required>
                  </div>
                  <p class="help-block" style="font-size:12px;">Gunakan kombinasi huruf, angka, dan simbol untuk keamanan optimal.</p>
                </div>

                <div class="form-group">
                  <label for="confirm_password">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-check"></i></span>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" maxlength="128" placeholder="Ulangi kata sandi baru" required>
                  </div>
                </div>

                <hr>
                <div class="form-group" style="margin-bottom:0;">
                  <button type="submit" class="btn btn-primary btn-round">
                    <span class="fa fa-save"></span> Simpan Kata Sandi Baru
                  </button>
                  <a href="index.php" class="btn btn-default btn-round pull-right">
                    <span class="fa fa-arrow-left"></span> Kembali ke Dashboard
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php
    }
}
