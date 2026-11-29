# DOKUMEN RENCANA PENGUJIAN PENERIMAAN PENGGUNA (UAT PLAN)
## Sistem Informasi Monitoring Akademik Sekolah (SIAKAD / SISMO)

---

### Informasi Dokumen

| Atribut | Keterangan |
|---|---|
| **Nama Sistem** | Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) |
| **Nomor Dokumen** | UAT-PLAN-SIAKAD-2026-V1.0 |
| **Versi Dokumen** | 1.0 (Final) |
| **Penyusun** | **Bagus Budi Satoto** — Web Developer |
| **Tanggal Dibuat** | 29 November 2026 |
| **Status** | Siap Dieksekusi |
| **Referensi SRS** | SRS-SIAKAD-2026-V1.0 |
| **Referensi FSD** | FSD-SIAKAD-2026-V1.0 |

---

## 1. Tujuan Pengujian

Dokumen ini mendefinisikan rencana, cakupan, skenario, dan kriteria kelulusan *User Acceptance Testing* (UAT) untuk memverifikasi bahwa sistem SIAKAD telah memenuhi seluruh kebutuhan fungsional dan non-fungsional yang tercantum dalam SRS, serta layak diserahterimakan kepada pihak sekolah sebagai pengguna akhir (*end-user*).

---

## 2. Lingkup Pengujian (Scope of Testing)

### 2.1 Modul yang Diuji

| Kode | Modul | Portal |
|:---:|---|---|
| TC-AUTH | Autentikasi & Kontrol Akses | Semua Portal |
| TC-M01 | Master Data & Kelembagaan | Admin Utama, Admin Sekolah |
| TC-M02 | Buku Induk Kesiswaan & Rombel | Admin Sekolah, TU |
| TC-M03 | Kurikulum & Penjadwalan KBM | Admin Sekolah |
| TC-M04 | Presensi & Rekap Kehadiran | Wali Kelas |
| TC-M05 | Penilaian Akademik & E-Rapor | Wali Kelas, Admin Sekolah |
| TC-M06 | Keuangan & Billing SPP | Tata Usaha |
| TC-M07 | Konseling & Kedisiplinan | Guru BK |
| TC-M08 | Portal Mandiri Siswa | Siswa |
| TC-M09 | Monitoring Wali Murid | Wali Murid |
| TC-M10 | Pesan Internal | Semua Portal |
| TC-M11 | Dashboard Kepala Sekolah | Kepala Sekolah |
| TC-SEC | Keamanan & Proteksi Data | Semua Portal |
| TC-UI | Antarmuka & Dark Mode | Semua Portal |
| TC-EXP | Ekspor & Cetak | Admin Sekolah, TU |
| TC-SYS | Backup & Audit Log | Admin Utama |

### 2.2 Yang Dikecualikan dari Pengujian
- Pengujian performa beban (load testing) di atas 500 pengguna konkuren
- Pengujian keamanan penetrasi lanjutan (penetration testing)
- Integrasi sistem eksternal (Dapodik, e-Rapor Kemendikbud)

---

## 3. Lingkungan Pengujian (Test Environment)

| Komponen | Spesifikasi |
|---|---|
| **Web Server** | Apache 2.4+ (XAMPP/Laragon) |
| **PHP Version** | PHP 7.4 |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ |
| **Browser** | Google Chrome 120+, Mozilla Firefox 121+, Edge 120+ |
| **OS Client** | Windows 10/11 |
| **Database Name** | `sismo_smkit` |
| **URL Base** | `http://localhost/siakad/` |

---

## 4. Aktor Pengujian (Test Actors)

| ID Aktor | Peran | Kredensial Uji |
|:---:|---|---|
| ACT-01 | Admin Utama | Sesuai `tb_admin` |
| ACT-02 | Admin Sekolah | NPSN + password sekolah |
| ACT-03 | Kepala Sekolah | Kode Guru (status: Kepala Sekolah) |
| ACT-04 | Wali Kelas | Kode Guru (status: Wali Kelas) |
| ACT-05 | Guru BK | Kode Guru (status: BK) |
| ACT-06 | Tata Usaha | Kode Guru (status: TU) |
| ACT-07 | Siswa | NIPD + password siswa |
| ACT-08 | Wali Murid | NIPD Siswa + password wali |

---

## 5. Skenario & Test Case

### TC-AUTH: Autentikasi & Kontrol Akses

| TC-ID | Nama Skenario | Langkah Uji | Data Uji | Expected Result | Prioritas |
|:---:|---|---|---|---|:---:|
| TC-AUTH-01 | Login berhasil Admin Sekolah | Buka `index.php`, masukkan NPSN + password valid, klik Login | NPSN valid, password benar | Redirect ke `admin_sekolah/index.php`, session aktif | High |
| TC-AUTH-02 | Login gagal — password salah | Masukkan NPSN valid, password salah | NPSN valid, password salah | Pesan error "Password salah", tidak ada redirect | High |
| TC-AUTH-03 | Login gagal — user tidak ditemukan | Masukkan NPSN tidak terdaftar | NPSN fiktif | Pesan error, tidak ada session | High |
| TC-AUTH-04 | Proteksi akses langsung tanpa login | Akses `admin_sekolah/index.php` tanpa login | URL langsung | Redirect ke halaman login | High |
| TC-AUTH-05 | Login semua 8 portal | Uji login di setiap portal (8 URL berbeda) | Tiap aktor sesuai tabel | Masing-masing masuk ke dashboard portal yang benar | High |
| TC-AUTH-06 | Logout berhasil | Klik tombol Logout di dropdown profil | — | Session dihapus, redirect ke `index.php` | High |
| TC-AUTH-07 | Isolasi data antar sekolah (multi-tenant) | Login dengan NPSN Sekolah A, cek apakah data Sekolah B tampil | 2 akun NPSN berbeda | Data hanya milik sekolah sendiri yang tampil | High |
| TC-AUTH-08 | Upgrade hash MD5 ke BCRYPT otomatis | Login dengan akun yang passwordnya masih MD5 | Akun legacy MD5 | Login berhasil + password di DB otomatis berubah ke BCRYPT | Medium |

---

### TC-M01: Master Data & Kelembagaan

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M01-01 | Lihat profil sekolah | Login Admin Sekolah → Menu Profil Sekolah | Data NPSN, nama, alamat tampil benar | High |
| TC-M01-02 | Edit profil sekolah | Ubah nama sekolah → Simpan | Data terupdate di DB, pesan sukses tampil | High |
| TC-M01-03 | Tambah data guru baru | Menu Guru → Tambah → isi form → Simpan | Guru baru muncul di daftar | High |
| TC-M01-04 | Edit data guru | Klik Edit pada baris guru → ubah nama → Simpan | Perubahan tersimpan | Medium |
| TC-M01-05 | Hapus data guru | Klik Hapus pada baris guru | Guru terhapus dari daftar, konfirmasi muncul sebelum hapus | Medium |
| TC-M01-06 | Tambah jurusan baru | Menu Jurusan → Tambah → Simpan | Jurusan muncul di daftar | Medium |

---

### TC-M02: Buku Induk Kesiswaan

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M02-01 | Tambah siswa baru | Menu Siswa → Tambah → isi NIPD, NISN, nama, kelas → Simpan | Siswa muncul di buku induk | High |
| TC-M02-02 | Validasi NIPD duplikat | Tambah siswa dengan NIPD yang sudah ada | Pesan error "NIPD sudah terdaftar" | High |
| TC-M02-03 | Edit data siswa | Klik Edit → ubah alamat → Simpan | Data terupdate | Medium |
| TC-M02-04 | Hapus siswa | Klik Hapus → konfirmasi → OK | Siswa terhapus | Medium |
| TC-M02-05 | Penempatan siswa ke kelas | Assign siswa ke rombel/kelas | Siswa masuk daftar kelas tersebut | High |

---

### TC-M03: Kurikulum & Penjadwalan KBM

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M03-01 | Tambah mata pelajaran | Menu Mapel → Tambah → isi kode, nama → Simpan | Mapel tampil di daftar | High |
| TC-M03-02 | Buat jadwal KBM | Menu Jadwal → Tambah → pilih kelas, mapel, guru, hari, jam | Jadwal tersimpan, tampil di tabel | High |
| TC-M03-03 | Lihat jadwal oleh siswa | Login Siswa → Menu Jadwal | Jadwal kelasnya tampil | High |
| TC-M03-04 | Lihat jadwal oleh guru | Login Guru/Wali Kelas → Jadwal Mengajar | Jadwal mengajar guru tampil | Medium |

---

### TC-M04: Presensi & Rekap Kehadiran

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M04-01 | Input absensi kelas | Wali Kelas → Absensi → pilih kelas, tanggal → isi H/S/I/A → Simpan | Absensi tersimpan di `tb_absensi` | High |
| TC-M04-02 | Rekap absensi per siswa | Lihat rekap absensi siswa tertentu | Total H/S/I/A per siswa tampil benar | High |
| TC-M04-03 | Absensi tampil di portal siswa | Login Siswa → Menu Absensi | Riwayat absensi dirinya tampil | High |
| TC-M04-04 | Absensi tampil di portal wali murid | Login Wali Murid → Absensi Anak | Absensi anak tampil | High |
| TC-M04-05 | Validasi tanggal absensi duplikat | Input absensi untuk tanggal yang sudah ada | Pesan peringatan atau update data | Medium |

---

### TC-M05: Penilaian Akademik & E-Rapor

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M05-01 | Input nilai tugas/UTS/UAS | Wali Kelas → Nilai → pilih kelas, mapel → isi nilai → Simpan | Nilai tersimpan di `tb_nilai_akademik` | High |
| TC-M05-02 | Lihat nilai oleh siswa | Login Siswa → Menu Nilai | Nilai per mapel tampil | High |
| TC-M05-03 | Lihat nilai oleh wali murid | Login Wali Murid → Nilai Anak | Nilai anak tampil | High |
| TC-M05-04 | Cetak rapor PDF | Admin Sekolah → Rapor → pilih siswa → Cetak | PDF rapor tergenerate dengan format benar, kop sekolah, tanda tangan | High |
| TC-M05-05 | Validasi nilai di luar range | Input nilai < 0 atau > 100 | Pesan error validasi | Medium |

---

### TC-M06: Keuangan & Billing SPP

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M06-01 | Buat tagihan SPP | TU → Tagihan → Tambah → pilih siswa/kelas, nominal, jatuh tempo | Tagihan tersimpan di `tb_tagihan` | High |
| TC-M06-02 | Input pembayaran | TU → Pembayaran → pilih tagihan → isi nominal bayar → Simpan | Status tagihan berubah Lunas | High |
| TC-M06-03 | Cetak kuitansi PDF | Klik Cetak Kuitansi pada baris pembayaran | PDF kuitansi A5 tergenerate, nominal terbilang benar | High |
| TC-M06-04 | Lihat status SPP oleh siswa | Login Siswa → SPP | Status Lunas/Menunggak per bulan tampil | High |
| TC-M06-05 | Lihat status SPP oleh wali murid | Login Wali Murid → Keuangan | Status pembayaran anak tampil | High |
| TC-M06-06 | Ekspor rekap pembayaran Excel | Admin/TU → Ekspor Excel | File .xls terunduh, data benar | Medium |

---

### TC-M07: Konseling & Kedisiplinan

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M07-01 | Tambah catatan pelanggaran | Guru BK → Pelanggaran → Tambah → pilih siswa, poin, keterangan | Pelanggaran tersimpan | High |
| TC-M07-02 | Tambah catatan konseling | Guru BK → Konseling → Tambah → pilih siswa, isi catatan | Konseling tersimpan di `tb_konseling` | High |
| TC-M07-03 | Lihat rekap poin siswa | Lihat akumulasi poin pelanggaran seorang siswa | Total poin tampil, riwayat detail tersedia | High |
| TC-M07-04 | Lihat rekap BK oleh wali murid | Login Wali Murid → Catatan Perilaku | Poin dan konseling anak tampil | Medium |

---

### TC-M08: Portal Mandiri Siswa

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M08-01 | Dashboard siswa tampil | Login Siswa → Dashboard | Profil, jadwal, absensi, nilai, tagihan ringkas tampil | High |
| TC-M08-02 | Ganti password mandiri | Siswa → Ganti Password → isi password lama, baru, konfirmasi | Password berhasil diubah, login ulang dengan password baru | High |
| TC-M08-03 | Akses data siswa lain | Manipulasi URL untuk NIPD siswa lain | Redirect/error, tidak tampil data orang lain | High |

---

### TC-M09: Monitoring Wali Murid

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M09-01 | Dashboard wali murid | Login Wali Murid | Dashboard anak dengan absensi, nilai, SPP, perilaku tampil | High |
| TC-M09-02 | Ganti password wali murid | Wali Murid → Ganti Password | Password berhasil diubah | High |

---

### TC-M10: Pesan Internal

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M10-01 | Kirim pesan baru | Menu Pesan → Tulis Pesan → pilih penerima → kirim | Pesan masuk ke inbox penerima | High |
| TC-M10-02 | Baca pesan masuk | Menu Pesan → Inbox → klik pesan | Isi pesan terbaca, status berubah "dibaca" | High |
| TC-M10-03 | Balas pesan | Klik Balas → isi balasan → kirim | Balasan terkirim | Medium |

---

### TC-M11: Dashboard Kepala Sekolah

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-M11-01 | Dashboard statistik tampil | Login Kepala Sekolah → Dashboard | 6 chart (siswa, guru, absensi, nilai, keuangan, pelanggaran) tampil dengan Chart.js | High |
| TC-M11-02 | Data grafik sesuai DB | Bandingkan angka di chart dengan data di DB | Angka konsisten | High |
| TC-M11-03 | Lihat laporan rekap | Menu Laporan di portal Kepala Sekolah | Laporan tabel tersedia | Medium |

---

### TC-SEC: Keamanan & Proteksi Data

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-SEC-01 | SQL Injection pada form login | Input `' OR '1'='1` di field NPSN/password | Login gagal, tidak ada error SQL di halaman | Critical |
| TC-SEC-02 | XSS pada form input | Input `<script>alert('xss')</script>` di field nama | Script tidak dieksekusi, tampil sebagai teks | Critical |
| TC-SEC-03 | Directory traversal | Akses `/../../../etc/passwd` | Error 403/404, tidak ada file sistem terbuka | Critical |
| TC-SEC-04 | Akses file `.htaccess` langsung | GET `http://localhost/siakad/.htaccess` | Error 403 Forbidden | High |
| TC-SEC-05 | BCRYPT tersimpan di DB | Periksa kolom password setelah login | Hash dimulai dengan `$2y$` (BCRYPT format) | High |
| TC-SEC-06 | Halaman error custom | Akses URL tidak ada | Tampil `error.php` dengan pesan 404 ramah pengguna | Medium |
| TC-SEC-07 | Audit log tercatat | Lakukan login/tambah data | Record tercatat di `tb_log_aktivitas` | Medium |
| TC-SEC-08 | Backup database 1 klik | Admin → Backup DB → Klik Backup | File SQL terunduh, berisi DDL + data | Medium |

---

### TC-UI: Antarmuka & Dark Mode

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-UI-01 | Toggle dark mode | Klik tombol 🌙 di navbar | Tema gelap aktif, semua elemen terbaca | High |
| TC-UI-02 | Persistensi dark mode | Aktifkan dark mode → refresh halaman | Dark mode tetap aktif (tersimpan di localStorage) | High |
| TC-UI-03 | Dark mode di semua portal | Uji dark mode di 8 portal berbeda | Konsisten di semua portal | Medium |
| TC-UI-04 | Responsif mobile (768px) | Buka di browser mobile / resize ke 768px | Sidebar collapse, tabel scrollable horizontal | Medium |
| TC-UI-05 | Halaman 404 ramah | Akses halaman tidak ada | Tampil halaman 404 dengan tombol kembali | Low |

---

### TC-EXP: Ekspor & Cetak

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-EXP-01 | Ekspor data siswa ke Excel | Admin → Data Siswa → Ekspor Excel | File .xls terunduh, semua kolom benar | High |
| TC-EXP-02 | Ekspor data guru ke Excel | Admin → Data Guru → Ekspor Excel | File .xls terunduh | Medium |
| TC-EXP-03 | Ekspor rekap nilai ke Excel | Admin → Nilai → Ekspor Excel | Data nilai per kelas di file Excel | Medium |
| TC-EXP-04 | Cetak rapor format A4 | Rapor → Cetak → Print dialog | Layout tidak pecah, kop sekolah tampil, margin benar | High |
| TC-EXP-05 | Cetak kuitansi format A5 | Pembayaran → Cetak Kuitansi → Print dialog | Layout A5 landscape, nominal terbilang benar | High |

---

### TC-SYS: Sistem & Audit

| TC-ID | Nama Skenario | Langkah Uji | Expected Result | Prioritas |
|:---:|---|---|---|:---:|
| TC-SYS-01 | Backup database | Admin Utama → Backup → Unduh DB | File SQL valid, dapat di-import ulang | High |
| TC-SYS-02 | Log aktivitas login | Periksa `tb_log_aktivitas` setelah login | Record login tercatat dengan waktu dan IP | Medium |
| TC-SYS-03 | Log aktivitas CRUD | Tambah/edit/hapus data → cek log | Aksi tercatat di audit trail | Medium |

---

## 6. Kriteria Kelulusan (Entry & Exit Criteria)

### 6.1 Entry Criteria (Syarat Mulai UAT)
- [ ] Database `sismo_smkit` sudah ter-import dan berisi data uji
- [ ] Web server (Apache + PHP) berjalan normal
- [ ] Semua 8 portal dapat diakses via browser
- [ ] Minimal 1 akun per peran (8 akun) tersedia
- [ ] Dokumen UAT Plan telah disetujui semua pihak

### 6.2 Exit Criteria (Syarat UAT Dinyatakan Selesai)
- [ ] Semua test case prioritas **Critical** dan **High** lulus (Pass)
- [ ] Tidak ada bug **Critical** yang belum diselesaikan
- [ ] Bug **Medium** di bawah 5 item terbuka
- [ ] Semua aktor telah menandatangani Berita Acara UAT
- [ ] Dokumen UAT Result terisi lengkap

---

## 7. Klasifikasi Defect (Bug Severity)

| Level | Definisi | Contoh |
|:---:|---|---|
| **Critical** | Sistem tidak bisa digunakan, data corrupt | Login tidak bisa, SQL error | 
| **High** | Fungsi utama gagal, ada workaround sulit | Rapor tidak bisa dicetak, nilai tidak tersimpan |
| **Medium** | Fungsi sekunder gagal, ada workaround mudah | Ekspor Excel kolom kurang, dark mode satu halaman |
| **Low** | Kosmetik atau typo, tidak mengganggu fungsi | Label tombol salah, margin tidak rapi |

---

## 8. Timeline Pengujian

| Fase | Aktivitas | Durasi |
|---|---|---|
| Fase 1 | Persiapan lingkungan & data uji | 1 hari |
| Fase 2 | UAT TC-AUTH & TC-SEC (Keamanan) | 1 hari |
| Fase 3 | UAT TC-M01 s/d TC-M06 (Modul Utama) | 2 hari |
| Fase 4 | UAT TC-M07 s/d TC-M11 & TC-UI (Portal & UI) | 1 hari |
| Fase 5 | UAT TC-EXP & TC-SYS (Ekspor & Sistem) | 1 hari |
| Fase 6 | Perbaikan bug & re-test | 1 hari |
| Fase 7 | Sign-off & Berita Acara | 1 hari |
| **Total** | | **~8 hari kerja** |

---

## 9. Lembar Persetujuan

| Peran | Nama | Tanda Tangan | Tanggal |
|---|---|---|---|
| Penyusun / Developer | Bagus Budi Satoto | | |
| Project Lead / Supervisor | | | |
| Perwakilan Sekolah | | | |
| QA / Tester | | | |
