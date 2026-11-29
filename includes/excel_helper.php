<?php
/**
 * ============================================================
 * Engine Ekspor Data ke Microsoft Excel (.xls) — SIAKAD
 * Sistem Informasi Monitoring Akademik Sekolah
 * ------------------------------------------------------------
 * Penulis : Bagus Budi Satoto (Web Developer)
 * Email   : bagusbudi1308@gmail.com
 * ------------------------------------------------------------
 * Fitur:
 *   - Format Excel Workbook XML/HTML (.xls) kompatibel dengan
 *     MS Excel, LibreOffice Calc, & Google Sheets
 *   - Menggunakan mso-number-format:\@ agar NISN/NIPD/NIP/No.HP
 *     tidak terpotong angka 0 di depan atau menjadi notasi ilmiah
 *   - Terintegrasi dengan Audit Trail (catat_log) & Prepared Statements
 * ============================================================
 */

include_once(__DIR__ . "/security_helper.php");
include_once(__DIR__ . "/audit_helper.php");

if (!function_exists('render_excel_export')) {
    function render_excel_export($conn, $npsn, $type, $allowed_types = ['siswa', 'nilai', 'absensi', 'pembayaran', 'karyawan']) {
        $type = clean_str($type, 30);
        if (!in_array($type, $allowed_types, true)) {
            die("Jenis laporan ekspor tidak valid atau tidak diizinkan.");
        }

        // Ambil profil sekolah untuk kop laporan
        $sekolah = db_fetch_one($conn, "SELECT nama_sekolah, jalan, kota, provinsi FROM tb_sekolah WHERE npsn = ?", "s", [$npsn]);
        $nama_sekolah = $sekolah ? $sekolah['nama_sekolah'] : 'SIAKAD Sekolah';
        $alamat_sek   = $sekolah ? trim(($sekolah['jalan'] ?? '') . ' ' . ($sekolah['kota'] ?? '') . ' ' . ($sekolah['provinsi'] ?? '')) : '';

        $title   = '';
        $headers = [];
        $rows    = [];
        $text_cols = []; // indeks kolom (0-based) yang harus dipaksa jadi Teks (@)

        switch ($type) {
            case 'siswa':
                $title = 'DATA INDUK SISWA';
                $headers = ['No', 'NIPD', 'NISN', 'Nama Siswa', 'L/P', 'Kelas', 'Jurusan', 'Tempat/Tgl Lahir', 'No. Telepon', 'Status'];
                $text_cols = [1, 2, 8];
                $stmt = mysqli_prepare($conn, "SELECT s.nipd, s.nisn, s.nama_siswa, s.jk, k.nama_kelas, j.nama_jurusan, s.tmp_lahir, s.tgl_lahir, s.telefon, s.status_sekolah 
                                               FROM tb_siswa s 
                                               LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas 
                                               LEFT JOIN tb_jurusan j ON s.id_jurusan = j.id_jurusan 
                                               WHERE s.npsn = ? ORDER BY s.nama_siswa ASC");
                mysqli_stmt_bind_param($stmt, "s", $npsn);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $no = 1;
                while ($r = mysqli_fetch_assoc($res)) {
                    $rows[] = [
                        $no++,
                        $r['nipd'],
                        $r['nisn'],
                        $r['nama_siswa'],
                        $r['jk'],
                        $r['nama_kelas'] ?? '-',
                        $r['nama_jurusan'] ?? '-',
                        trim(($r['tmp_lahir'] ?? '') . ', ' . ($r['tgl_lahir'] ?? ''), ', '),
                        $r['telefon'] ?? '-',
                        $r['status_sekolah'] ?? '-'
                    ];
                }
                mysqli_stmt_close($stmt);
                break;

            case 'nilai':
                $title = 'REKAPITULASI NILAI AKADEMIK SISWA';
                $headers = ['No', 'NIPD', 'Nama Siswa', 'Kelas', 'Jurusan', 'Mata Pelajaran', 'Semester', 'Tahun', 'Nilai', 'Predikat', 'Keterangan'];
                $text_cols = [1];
                $stmt = mysqli_prepare($conn, "SELECT n.nipd, s.nama_siswa, k.nama_kelas, j.nama_jurusan, p.nama_pelajaran, n.semester, n.tahun, n.nilai, n.bobot, n.keterangan 
                                               FROM tb_nilai_akademik n 
                                               LEFT JOIN tb_siswa s ON n.nipd = s.nipd 
                                               LEFT JOIN tb_pelajaran p ON n.kode_mapel = p.kode_mapel 
                                               LEFT JOIN tb_kelas k ON n.id_kelas = k.id_kelas 
                                               LEFT JOIN tb_jurusan j ON n.id_jurusan = j.id_jurusan 
                                               WHERE n.npsn = ? ORDER BY s.nama_siswa ASC, p.nama_pelajaran ASC");
                mysqli_stmt_bind_param($stmt, "s", $npsn);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $no = 1;
                while ($r = mysqli_fetch_assoc($res)) {
                    $rows[] = [
                        $no++,
                        $r['nipd'],
                        $r['nama_siswa'] ?? '-',
                        $r['nama_kelas'] ?? '-',
                        $r['nama_jurusan'] ?? '-',
                        $r['nama_pelajaran'] ?? '-',
                        $r['semester'] ?? '-',
                        $r['tahun'] ?? '-',
                        $r['nilai'] !== '' ? $r['nilai'] : '0',
                        $r['bobot'] ?: '-',
                        $r['keterangan'] ?? '-'
                    ];
                }
                mysqli_stmt_close($stmt);
                break;

            case 'absensi':
                $title = 'REKAPITULASI PRESENSI / ABSENSI SISWA';
                $headers = ['No', 'Kode Absensi', 'NIPD', 'Nama Siswa', 'Mata Pelajaran', 'Jam Ke', 'Status Kehadiran', 'Tanggal'];
                $text_cols = [1, 2];
                $stmt = mysqli_prepare($conn, "SELECT a.kode_absensi, a.nipd, s.nama_siswa, p.nama_pelajaran, a.jam_mapel, a.keterangan, a.tanggal 
                                               FROM tb_absensi a 
                                               LEFT JOIN tb_siswa s ON a.nipd = s.nipd 
                                               LEFT JOIN tb_pelajaran p ON a.kode_mapel = p.kode_mapel 
                                               WHERE a.npsn = ? AND a.keterangan != '' ORDER BY a.tanggal DESC, s.nama_siswa ASC");
                mysqli_stmt_bind_param($stmt, "s", $npsn);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $no = 1;
                $map_ket = ['M' => 'Masuk', 'S' => 'Sakit', 'I' => 'Izin', 'A' => 'Alpha'];
                while ($r = mysqli_fetch_assoc($res)) {
                    $ket_raw = $r['keterangan'];
                    $ket_lbl = $map_ket[$ket_raw] ?? $ket_raw;
                    $rows[] = [
                        $no++,
                        $r['kode_absensi'],
                        $r['nipd'],
                        $r['nama_siswa'] ?? '-',
                        $r['nama_pelajaran'] ?? '-',
                        $r['jam_mapel'] ?? '-',
                        $ket_lbl,
                        $r['tanggal'] ?? '-'
                    ];
                }
                mysqli_stmt_close($stmt);
                break;

            case 'pembayaran':
                $title = 'LAPORAN TRANSAKSI PEMBAYARAN SPP & ADMINISTRASI';
                $headers = ['No', 'ID Pembayaran', 'NIPD', 'Nama Siswa', 'Jenis Tagihan', 'Nominal Tagihan', 'Nominal Dibayar', 'Tanggal Bayar', 'Status / Sisa'];
                $text_cols = [1, 2];
                $stmt = mysqli_prepare($conn, "SELECT pb.id_pembayaran, pb.nipd, s.nama_siswa, t.nama_tagihan, t.nominal_tagihan, pb.nominal_pembayaran, pb.tanggal_pembayaran, pb.keterangan_bayar 
                                               FROM tb_pembayaran pb 
                                               LEFT JOIN tb_siswa s ON pb.nipd = s.nipd 
                                               LEFT JOIN tb_tagihan t ON pb.id_tagihan = t.id_tagihan 
                                               WHERE pb.npsn = ? ORDER BY pb.tanggal_pembayaran DESC");
                mysqli_stmt_bind_param($stmt, "s", $npsn);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $no = 1;
                while ($r = mysqli_fetch_assoc($res)) {
                    $status_bayar = ($r['keterangan_bayar'] === 'Lunas') ? 'Lunas' : 'Sisa Rp ' . number_format((float)$r['keterangan_bayar'], 0, ',', '.');
                    $rows[] = [
                        $no++,
                        $r['id_pembayaran'],
                        $r['nipd'],
                        $r['nama_siswa'] ?? '-',
                        $r['nama_tagihan'] ?? '-',
                        'Rp ' . number_format((float)($r['nominal_tagihan'] ?? 0), 0, ',', '.'),
                        'Rp ' . number_format((float)$r['nominal_pembayaran'], 0, ',', '.'),
                        $r['tanggal_pembayaran'] ?? '-',
                        $status_bayar
                    ];
                }
                mysqli_stmt_close($stmt);
                break;

            case 'karyawan':
                $title = 'DATA TENAGA PENDIDIK & KARYAWAN';
                $headers = ['No', 'Kode Guru', 'NIP', 'Nama Lengkap', 'L/P', 'Jabatan / Status', 'Bidang / Mapel', 'No. Telepon', 'Alamat'];
                $text_cols = [1, 2, 7];
                $stmt = mysqli_prepare($conn, "SELECT kode_guru, nip, nama_karyawan, jk, status_kepegawaian, bidang, telefon, alamat 
                                               FROM tb_karyawan WHERE npsn = ? ORDER BY nama_karyawan ASC");
                mysqli_stmt_bind_param($stmt, "s", $npsn);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $no = 1;
                while ($r = mysqli_fetch_assoc($res)) {
                    $rows[] = [
                        $no++,
                        $r['kode_guru'],
                        $r['nip'] ?? '-',
                        $r['nama_karyawan'],
                        $r['jk'] ?? '-',
                        $r['status_kepegawaian'] ?? '-',
                        $r['bidang'] ?: '-',
                        $r['telefon'] ?? '-',
                        $r['alamat'] ?? '-'
                    ];
                }
                mysqli_stmt_close($stmt);
                break;
        }

        // Catat ke Audit Trail
        catat_log($conn, 'EKSPOR', 'Ekspor Excel', "Mengekspor laporan $title (" . count($rows) . " baris data) ke format Excel (.xls)");

        $filename = 'siakad_' . $type . '_' . date('Ymd_His') . '.xls';
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        $colspan = count($headers);
        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
        echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        echo '<style>
                body { font-family: Arial, sans-serif; font-size: 11pt; }
                table { border-collapse: collapse; width: 100%; }
                th { background-color: #2980b9; color: #ffffff; font-weight: bold; border: 1px solid #1c5980; padding: 8px; text-align: center; }
                td { border: 1px solid #cbd5e1; padding: 6px 8px; vertical-align: middle; }
                .text-cell { mso-number-format:"\@"; }
                .title { font-size: 14pt; font-weight: bold; text-align: center; }
                .subtitle { font-size: 10pt; text-align: center; color: #475569; }
              </style></head><body>';
        echo '<table>';
        echo '<tr><td colspan="' . $colspan . '" class="title" style="border:none;">' . htmlspecialchars(strtoupper($nama_sekolah)) . '</td></tr>';
        if ($alamat_sek !== '') {
            echo '<tr><td colspan="' . $colspan . '" class="subtitle" style="border:none;">' . htmlspecialchars($alamat_sek) . '</td></tr>';
        }
        echo '<tr><td colspan="' . $colspan . '" class="title" style="border:none; padding-top:8px;">' . htmlspecialchars($title) . '</td></tr>';
        echo '<tr><td colspan="' . $colspan . '" class="subtitle" style="border:none; padding-bottom:10px;">Dicetak pada: ' . date('d/m/Y H:i:s') . ' | Total Data: ' . count($rows) . '</td></tr>';
        echo '<tr>';
        foreach ($headers as $h) {
            echo '<th>' . htmlspecialchars($h) . '</th>';
        }
        echo '</tr>';

        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($row as $idx => $cell) {
                $cls = in_array($idx, $text_cols, true) ? ' class="text-cell"' : '';
                echo '<td' . $cls . '>' . htmlspecialchars((string)$cell) . '</td>';
            }
            echo '</tr>';
        }
        echo '</table></body></html>';
        exit;
    }
}
?>
