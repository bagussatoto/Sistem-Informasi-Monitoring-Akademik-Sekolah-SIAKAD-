# DOKUMEN HASIL PENGUJIAN PENERIMAAN PENGGUNA (UAT RESULT)
## Sistem Informasi Monitoring Akademik Sekolah (SIAKAD / SISMO)

---

### Informasi Dokumen

| Atribut | Keterangan |
|---|---|
| **Nama Sistem** | Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) |
| **Nomor Dokumen** | UAT-RESULT-SIAKAD-2026-V1.0 |
| **Versi Dokumen** | 1.0 |
| **Penyusun** | **Bagus Budi Satoto** — Web Developer |
| **Tanggal Dibuat** | 29 November 2026 |
| **Referensi UAT Plan** | UAT-PLAN-SIAKAD-2026-V1.0 |

---

## Petunjuk Pengisian

| Simbol | Keterangan |
|:---:|---|
| ✅ | **PASS** — Fungsi bekerja sesuai expected result |
| ❌ | **FAIL** — Fungsi tidak sesuai, ada bug |
| ⏭️ | **SKIP** — Tidak diuji (catat alasan) |
| 🔄 | **RETEST** — Sudah diperbaiki, menunggu pengujian ulang |

---

## 1. Hasil Pengujian TC-AUTH: Autentikasi & Kontrol Akses

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan Bug / Keterangan |
|:---:|---|:---:|---|---|---|
| TC-AUTH-01 | Login berhasil Admin Sekolah | | | | |
| TC-AUTH-02 | Login gagal — password salah | | | | |
| TC-AUTH-03 | Login gagal — user tidak ditemukan | | | | |
| TC-AUTH-04 | Proteksi akses langsung tanpa login | | | | |
| TC-AUTH-05 | Login semua 8 portal | | | | |
| TC-AUTH-06 | Logout berhasil | | | | |
| TC-AUTH-07 | Isolasi data antar sekolah | | | | |
| TC-AUTH-08 | Upgrade hash MD5 ke BCRYPT otomatis | | | | |

**Sub-total AUTH**: Pass: ___ / Fail: ___ / Skip: ___

---

## 2. Hasil Pengujian TC-M01: Master Data & Kelembagaan

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M01-01 | Lihat profil sekolah | | | | |
| TC-M01-02 | Edit profil sekolah | | | | |
| TC-M01-03 | Tambah data guru baru | | | | |
| TC-M01-04 | Edit data guru | | | | |
| TC-M01-05 | Hapus data guru | | | | |
| TC-M01-06 | Tambah jurusan baru | | | | |

**Sub-total M01**: Pass: ___ / Fail: ___ / Skip: ___

---

## 3. Hasil Pengujian TC-M02: Buku Induk Kesiswaan

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M02-01 | Tambah siswa baru | | | | |
| TC-M02-02 | Validasi NIPD duplikat | | | | |
| TC-M02-03 | Edit data siswa | | | | |
| TC-M02-04 | Hapus siswa | | | | |
| TC-M02-05 | Penempatan siswa ke kelas | | | | |

**Sub-total M02**: Pass: ___ / Fail: ___ / Skip: ___

---

## 4. Hasil Pengujian TC-M03: Kurikulum & Penjadwalan KBM

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M03-01 | Tambah mata pelajaran | | | | |
| TC-M03-02 | Buat jadwal KBM | | | | |
| TC-M03-03 | Lihat jadwal oleh siswa | | | | |
| TC-M03-04 | Lihat jadwal oleh guru | | | | |

**Sub-total M03**: Pass: ___ / Fail: ___ / Skip: ___

---

## 5. Hasil Pengujian TC-M04: Presensi & Rekap Kehadiran

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M04-01 | Input absensi kelas | | | | |
| TC-M04-02 | Rekap absensi per siswa | | | | |
| TC-M04-03 | Absensi tampil di portal siswa | | | | |
| TC-M04-04 | Absensi tampil di portal wali murid | | | | |
| TC-M04-05 | Validasi tanggal absensi duplikat | | | | |

**Sub-total M04**: Pass: ___ / Fail: ___ / Skip: ___

---

## 6. Hasil Pengujian TC-M05: Penilaian Akademik & E-Rapor

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M05-01 | Input nilai tugas/UTS/UAS | | | | |
| TC-M05-02 | Lihat nilai oleh siswa | | | | |
| TC-M05-03 | Lihat nilai oleh wali murid | | | | |
| TC-M05-04 | Cetak rapor PDF | | | | |
| TC-M05-05 | Validasi nilai di luar range | | | | |

**Sub-total M05**: Pass: ___ / Fail: ___ / Skip: ___

---

## 7. Hasil Pengujian TC-M06: Keuangan & Billing SPP

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M06-01 | Buat tagihan SPP | | | | |
| TC-M06-02 | Input pembayaran | | | | |
| TC-M06-03 | Cetak kuitansi PDF | | | | |
| TC-M06-04 | Lihat status SPP oleh siswa | | | | |
| TC-M06-05 | Lihat status SPP oleh wali murid | | | | |
| TC-M06-06 | Ekspor rekap pembayaran Excel | | | | |

**Sub-total M06**: Pass: ___ / Fail: ___ / Skip: ___

---

## 8. Hasil Pengujian TC-M07: Konseling & Kedisiplinan

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M07-01 | Tambah catatan pelanggaran | | | | |
| TC-M07-02 | Tambah catatan konseling | | | | |
| TC-M07-03 | Lihat rekap poin siswa | | | | |
| TC-M07-04 | Lihat rekap BK oleh wali murid | | | | |

**Sub-total M07**: Pass: ___ / Fail: ___ / Skip: ___

---

## 9. Hasil Pengujian TC-M08: Portal Mandiri Siswa

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M08-01 | Dashboard siswa tampil | | | | |
| TC-M08-02 | Ganti password mandiri | | | | |
| TC-M08-03 | Akses data siswa lain (isolasi) | | | | |

**Sub-total M08**: Pass: ___ / Fail: ___ / Skip: ___

---

## 10. Hasil Pengujian TC-M09: Monitoring Wali Murid

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M09-01 | Dashboard wali murid | | | | |
| TC-M09-02 | Ganti password wali murid | | | | |

**Sub-total M09**: Pass: ___ / Fail: ___ / Skip: ___

---

## 11. Hasil Pengujian TC-M10: Pesan Internal

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M10-01 | Kirim pesan baru | | | | |
| TC-M10-02 | Baca pesan masuk | | | | |
| TC-M10-03 | Balas pesan | | | | |

**Sub-total M10**: Pass: ___ / Fail: ___ / Skip: ___

---

## 12. Hasil Pengujian TC-M11: Dashboard Kepala Sekolah

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-M11-01 | Dashboard statistik tampil | | | | |
| TC-M11-02 | Data grafik sesuai DB | | | | |
| TC-M11-03 | Lihat laporan rekap | | | | |

**Sub-total M11**: Pass: ___ / Fail: ___ / Skip: ___

---

## 13. Hasil Pengujian TC-SEC: Keamanan

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-SEC-01 | SQL Injection pada form login | | | | |
| TC-SEC-02 | XSS pada form input | | | | |
| TC-SEC-03 | Directory traversal | | | | |
| TC-SEC-04 | Akses file `.htaccess` langsung | | | | |
| TC-SEC-05 | BCRYPT tersimpan di DB | | | | |
| TC-SEC-06 | Halaman error custom | | | | |
| TC-SEC-07 | Audit log tercatat | | | | |
| TC-SEC-08 | Backup database 1 klik | | | | |

**Sub-total SEC**: Pass: ___ / Fail: ___ / Skip: ___

---

## 14. Hasil Pengujian TC-UI: Antarmuka & Dark Mode

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-UI-01 | Toggle dark mode | | | | |
| TC-UI-02 | Persistensi dark mode | | | | |
| TC-UI-03 | Dark mode di semua portal | | | | |
| TC-UI-04 | Responsif mobile (768px) | | | | |
| TC-UI-05 | Halaman 404 ramah | | | | |

**Sub-total UI**: Pass: ___ / Fail: ___ / Skip: ___

---

## 15. Hasil Pengujian TC-EXP: Ekspor & Cetak

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-EXP-01 | Ekspor data siswa ke Excel | | | | |
| TC-EXP-02 | Ekspor data guru ke Excel | | | | |
| TC-EXP-03 | Ekspor rekap nilai ke Excel | | | | |
| TC-EXP-04 | Cetak rapor format A4 | | | | |
| TC-EXP-05 | Cetak kuitansi format A5 | | | | |

**Sub-total EXP**: Pass: ___ / Fail: ___ / Skip: ___

---

## 16. Hasil Pengujian TC-SYS: Sistem & Audit

| TC-ID | Nama Skenario | Status | Tester | Tanggal | Catatan |
|:---:|---|:---:|---|---|---|
| TC-SYS-01 | Backup database | | | | |
| TC-SYS-02 | Log aktivitas login | | | | |
| TC-SYS-03 | Log aktivitas CRUD | | | | |

**Sub-total SYS**: Pass: ___ / Fail: ___ / Skip: ___

---

## 17. Rekapitulasi Hasil UAT

| Kelompok Pengujian | Total TC | Pass | Fail | Skip | % Pass |
|---|:---:|:---:|:---:|:---:|:---:|
| TC-AUTH | 8 | | | | |
| TC-M01 | 6 | | | | |
| TC-M02 | 5 | | | | |
| TC-M03 | 4 | | | | |
| TC-M04 | 5 | | | | |
| TC-M05 | 5 | | | | |
| TC-M06 | 6 | | | | |
| TC-M07 | 4 | | | | |
| TC-M08 | 3 | | | | |
| TC-M09 | 2 | | | | |
| TC-M10 | 3 | | | | |
| TC-M11 | 3 | | | | |
| TC-SEC | 8 | | | | |
| TC-UI | 5 | | | | |
| TC-EXP | 5 | | | | |
| TC-SYS | 3 | | | | |
| **TOTAL** | **75** | | | | |

---

## 18. Daftar Bug / Defect

| Bug-ID | TC-ID | Deskripsi Bug | Severity | Status | Tanggal Temukan | Tanggal Perbaiki |
|:---:|:---:|---|:---:|---|---|---|
| BUG-001 | | | | Open | | |
| BUG-002 | | | | Open | | |

---

## 19. Kesimpulan & Rekomendasi

**Kesimpulan**:

> _Diisi setelah pengujian selesai_

**Rekomendasi**:

> _Diisi setelah pengujian selesai_

**Keputusan**:
- [ ] ✅ **ACCEPTED** — Sistem diterima dan siap diserahterimakan
- [ ] ⚠️ **CONDITIONAL ACCEPT** — Diterima dengan syarat perbaikan bug tertentu
- [ ] ❌ **REJECTED** — Sistem belum memenuhi kriteria, pengujian ulang diperlukan

---

## 20. Tanda Tangan Persetujuan

| Peran | Nama Lengkap | Tanda Tangan | Tanggal |
|---|---|---|---|
| Developer / Penyusun | Bagus Budi Satoto | | |
| Project Supervisor | | | |
| Perwakilan Manajemen Sekolah | | | |
| Tester / QA | | | |
| Kepala Sekolah | | | |
