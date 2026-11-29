# CHANGELOG
## Sistem Informasi Monitoring Akademik Sekolah (SIAKAD / SISMO)

Semua perubahan penting pada proyek ini didokumentasikan di file ini.  
Format mengikuti [Keep a Changelog](https://keepachangelog.com/en/1.0.0/) dan versioning mengikuti [Semantic Versioning](https://semver.org/).

---

## [v2.0.0] — 2026-11-29

### 🆕 Added (Ditambahkan)

#### Keamanan
- **BCRYPT Password Upgrade** — Semua 8 portal login kini menggunakan `password_verify()` + `password_hash(PASSWORD_BCRYPT)`. Mendukung backward compatibility dengan hash MD5 (32-char & 20-char truncated) dan auto-rehash ke BCRYPT pada login pertama.
- **Prepared Statements** — Semua query kritis (login, INSERT, UPDATE) menggunakan MySQLi prepared statements untuk mencegah SQL Injection.
- **Input Sanitization** — Helper `clean_str()` di `includes/security_helper.php` untuk sanitasi semua input pengguna.
- **Proteksi Direktori** — `.htaccess` dengan `Options -Indexes`, blokir akses langsung ke `.htaccess` dan `.git`.
- **Log Aktivitas / Audit Trail** — Tabel `tb_log_aktivitas` mencatat seluruh aksi pengguna (login, tambah, edit, hapus) dengan timestamp.

#### Fitur Baru
- **Dashboard Grafik Statistik** — 6 chart interaktif berbasis Chart.js v4.4.1 (lokal) di portal Admin Sekolah, Kepala Sekolah, dan Admin Utama: distribusi siswa, guru, absensi, nilai, keuangan, pelanggaran.
- **Ekspor Excel (.xls)** — Export data siswa, guru, nilai, absensi, dan keuangan ke format Excel langsung dari browser tanpa library tambahan (HTML table export).
- **Ganti Password Mandiri** — Semua 8 portal memiliki halaman `/ganti_password.php`. Tersedia di dropdown navbar profil. Menggunakan BCRYPT untuk penyimpanan password baru.
- **Halaman Error Custom** — `error.php` menangani HTTP 400, 403, 404, 500, 503 dengan tampilan ramah pengguna dan tombol navigasi kembali. `404.php` sebagai alias.
- **Mode Gelap (Dark Mode)** — Toggle 🌙/☀️ di navbar semua portal. Preferensi tersimpan di `localStorage`. Mendukung Bootstrap 3 Miminium theme, Chart.js color inversion, semua komponen UI.
- **Backup Database 1 Klik** — Unduh backup SQL database langsung dari panel admin tanpa tools tambahan.
- **Cetak Rapor PDF** — `cetak_rapor.php` format A4 dengan kop sekolah, biodata siswa, tabel nilai, rekap absensi, catatan wali kelas, dan 3 kolom tanda tangan.
- **Cetak Kuitansi PDF** — `cetak_kuitansi.php` format A5 landscape dengan nominal terbilang rupiah dinamis dan nomor kuitansi otomatis.

#### Dokumentasi
- `docs/UAT_PLAN.md` — Rencana pengujian UAT dengan 75 test case dari 16 kelompok
- `docs/UAT_RESULT.md` — Form hasil pengujian UAT siap isi
- `docs/USER_MANUAL.md` — Panduan pengguna per peran (8 role)
- `docs/BERITA_ACARA_UAT.md` — Template berita acara serah terima sistem
- `docs/SRS_FORMAL_SIAKAD.md` — Software Requirements Specification (IEEE 830)
- `docs/MODUL_FUNGSIONAL.md` — Functional Specification Document (FSD)
- `docs/JURNAL_ILMIAH_SIAKAD.md` — Jurnal ilmiah sistem
- `docs/DATABASE_DDL.md` — Skema DDL database lengkap

#### CI/CD
- `.github/workflows/php-lint.yml` — PHP syntax lint otomatis pada PHP 7.4, 8.1, 8.2
- `.github/workflows/security-check.yml` — Pemindaian pola SQL Injection dan pemeriksaan file keamanan
- `.github/workflows/release.yml` — Auto-release artifact pada push tag `v*.*.*`
- `README.md` — Badge CI status, tech stack, feature list, metadata lengkap

#### Infrastruktur
- `includes/security_helper.php` — `clean_str()`, `db_fetch_one()`, `db_execute()`, `abort_alert()`, `require_session_npsn()`
- `includes/audit_helper.php` — `catat_log()` untuk audit trail terpusat
- `includes/excel_helper.php` — `render_excel_export()` untuk ekspor HTML-to-Excel
- `includes/dashboard_helper.php` — `get_dashboard_stats()`, `render_dashboard_charts_html()`, `render_dashboard_charts_js()`
- `includes/password_helper.php` — `resolve_current_account()`, `handle_change_password()`, `render_change_password_card()`
- `includes/ganti_password_page.php` — Template halaman ganti password
- `asset/js/plugins/chart.umd.min.js` — Chart.js v4.4.1 UMD (lokal, 205 KB)
- `asset/css/dark-mode.css` — Stylesheet tema gelap
- `asset/js/dark-mode.js` — Script toggle dark mode + Chart.js color inversion

### 🔧 Changed (Diubah)
- Semua 8 `proses/login.php` diupgrade ke sistem verifikasi multi-layer BCRYPT dengan auto-rehash
- 376 file PHP sidebar ditambah menu "Ganti Password" (dropdown profil)
- 412 file PHP halaman utama ditambah inject `dark-mode.css` dan `dark-mode.js`
- `admin_sekolah/index.php`, `kepala_sekolah/index.php`, `admin_utama/index.php` ditambah section grafik Chart.js

### 🔒 Security (Keamanan)
- Semua password di database akan otomatis ter-upgrade ke BCRYPT pada login berikutnya
- Directory listing dinonaktifkan via `.htaccess`
- Akses langsung ke file konfigurasi (`.htaccess`, `.git`) diblokir

---

## [v1.0.0] — 2026-11-24 (Initial Release)

### 🆕 Added
- Rilis pertama Sistem Informasi Monitoring Akademik Sekolah (SIAKAD)
- 8 portal pengguna: Admin Utama, Admin Sekolah, Kepala Sekolah, Wali Kelas, Guru BK, Tata Usaha, Siswa, Wali Murid
- 11 modul fungsional utama (MOD-01 s.d. MOD-11)
- Autentikasi berbasis session PHP dengan hash MD5
- CRUD lengkap: data sekolah, guru, siswa, kelas, jurusan, mata pelajaran, jadwal
- Manajemen presensi dan nilai akademik
- Billing SPP dan keuangan sekolah
- Bimbingan Konseling dan rekam pelanggaran
- Perpesanan internal antar pengguna
- Bootstrap 3.3.7 Miminium Theme, jQuery 2.1.4, FontAwesome 4.x

---

## Legenda Versi

| Jenis | Deskripsi |
|---|---|
| **MAJOR** (X.0.0) | Perubahan besar, tidak kompatibel mundur |
| **MINOR** (x.Y.0) | Penambahan fitur baru, kompatibel mundur |
| **PATCH** (x.y.Z) | Perbaikan bug, tidak ada fitur baru |

---

*SIAKAD dikembangkan oleh **Bagus Budi Satoto** (bagusbudi1308@gmail.com)*
