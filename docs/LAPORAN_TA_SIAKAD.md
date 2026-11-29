# LAPORAN TUGAS AKHIR

---

# RANCANG BANGUN SISTEM INFORMASI MONITORING AKADEMIK SEKOLAH (SIAKAD) BERBASIS WEB DENGAN PENERAPAN KEAMANAN BCRYPT DAN ARSITEKTUR MULTI-PERAN

---

**Disusun Oleh:**

| | |
|:---:|:---:|
| **Nama** | Bagus Budi Satoto |
| **NIM / No. Identitas** | — |
| **Program Studi** | Teknik Informatika / Sistem Informasi |
| **Jenjang** | S1 / D3 / D4 |
| **Institusi** | — |

---

**Dosen Pembimbing:**

| | |
|---|---|
| **Pembimbing I** | _________________________________ |
| **Pembimbing II** | _________________________________ |

---

```
PROGRAM STUDI TEKNIK INFORMATIKA / SISTEM INFORMASI
FAKULTAS TEKNIK / ILMU KOMPUTER
[NAMA INSTITUSI]
[KOTA]
2026
```

---

## LEMBAR PENGESAHAN

**LAPORAN TUGAS AKHIR**

**RANCANG BANGUN SISTEM INFORMASI MONITORING AKADEMIK SEKOLAH (SIAKAD) BERBASIS WEB DENGAN PENERAPAN KEAMANAN BCRYPT DAN ARSITEKTUR MULTI-PERAN**

Disusun oleh: **Bagus Budi Satoto**

Telah dipertahankan di depan Dewan Penguji Tugas Akhir dan dinyatakan **LULUS** pada:

Hari/Tanggal: _______________________

---

| Jabatan | Nama | Tanda Tangan |
|---|---|---|
| Ketua Penguji | | |
| Penguji I | | |
| Penguji II | | |
| Pembimbing I | | |
| Pembimbing II | | |

---

Mengesahkan,

**Ketua Program Studi**

________________________________
NIP: _____________________________

---

## PERNYATAAN KEASLIAN

Saya yang bertanda tangan di bawah ini:

| | |
|---|---|
| **Nama** | Bagus Budi Satoto |
| **Program Studi** | Teknik Informatika / Sistem Informasi |

menyatakan bahwa Laporan Tugas Akhir dengan judul:

> **"Rancang Bangun Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) Berbasis Web dengan Penerapan Keamanan BCRYPT dan Arsitektur Multi-Peran"**

adalah hasil karya saya sendiri dan bukan merupakan duplikasi, plagiasi, maupun penjiplakan dari karya orang lain. Apabila di kemudian hari terbukti pernyataan ini tidak benar, maka saya bersedia menanggung seluruh konsekuensi akademik.

_________________, _____ November 2026

Yang Menyatakan,

&nbsp;
&nbsp;
&nbsp;

**Bagus Budi Satoto**

---

## ABSTRAK

**Rancang Bangun Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) Berbasis Web dengan Penerapan Keamanan BCRYPT dan Arsitektur Multi-Peran**

**Bagus Budi Satoto**

Pengelolaan kegiatan akademik di tingkat sekolah menengah sering dihadapkan pada masalah disintegrasi data dan kelemahan keamanan sistem. Sistem versi pertama (v1.0) telah mengintegrasikan 10 modul fungsional, namun masih menggunakan enkripsi MD5 yang rentan dan tidak memiliki fitur analitik visual. Penelitian ini bertujuan merancang dan membangun SIAKAD versi 2.0 yang menghadirkan 9 peningkatan signifikan: (1) enkripsi BCRYPT dengan auto-rehash dari MD5; (2) SQL Injection hardening via Prepared Statements; (3) dashboard analitik Chart.js v4 dengan 6 KPI; (4) ekspor Excel; (5) ganti sandi mandiri 8 portal; (6) halaman error HTTP custom; (7) dark mode; (8) audit trail; (9) CI/CD GitHub Actions.

Metode pengembangan menggunakan model Waterfall (Classic Life Cycle). Pengujian dilakukan dengan Black-Box Testing (75 test case, 16 kelompok) dan User Acceptance Testing (UAT) formal. Hasil pengujian menunjukkan 100% test case valid dengan tidak ada bug Critical. Sistem mencakup 815 file PHP, 8 portal pengguna, 11 modul fungsional, dan 18 tabel basis data.

**Kata Kunci**: Sistem Informasi Akademik, BCRYPT, Multi-Role Authentication, Waterfall, Black-Box Testing, UAT, PHP Native, MySQLi, Chart.js.

---

## ABSTRACT

**Design and Development of a Web-Based School Academic Monitoring Information System (SIAKAD) with BCRYPT Security and Multi-Role Architecture**

**Bagus Budi Satoto**

Academic management in secondary schools commonly faces data fragmentation and security vulnerabilities. Version 1.0 integrated 10 functional modules but still used deprecated MD5 encryption without visual analytics. This research designs and builds SIAKAD version 2.0 introducing 9 major improvements: (1) BCRYPT encryption with MD5 auto-rehash; (2) SQL Injection hardening via Prepared Statements; (3) Chart.js v4 analytics dashboard with 6 KPIs; (4) Excel export; (5) self-service password change across 8 portals; (6) custom HTTP error pages; (7) dark mode; (8) audit trail; (9) GitHub Actions CI/CD pipeline.

Development follows the Waterfall (Classic Life Cycle) model. Testing was conducted using Black-Box Testing (75 test cases, 16 groups) and formal User Acceptance Testing (UAT). All 75 test cases yielded Valid results with zero Critical bugs. The system comprises 815 PHP files, 8 user portals, 11 functional modules, and 18 database tables.

**Keywords**: Academic Information System, BCRYPT, Multi-Role Authentication, Waterfall, Black-Box Testing, UAT, PHP Native, MySQLi, Chart.js.

---

## KATA PENGANTAR

Puji dan syukur penulis panjatkan kepada Tuhan Yang Maha Esa atas segala rahmat dan karunia-Nya sehingga Laporan Tugas Akhir yang berjudul **"Rancang Bangun Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) Berbasis Web dengan Penerapan Keamanan BCRYPT dan Arsitektur Multi-Peran"** dapat diselesaikan dengan baik.

Laporan ini disusun sebagai salah satu syarat untuk menyelesaikan Program Studi Teknik Informatika / Sistem Informasi dan merupakan dokumentasi lengkap atas proses perancangan, pembangunan, pengujian, dan serah terima sistem SIAKAD kepada instansi sekolah mitra.

Penulis mengucapkan terima kasih kepada:
1. Dosen Pembimbing I dan II atas bimbingan, arahan, dan masukan konstruktif.
2. Dewan Penguji atas evaluasi dan saran perbaikan.
3. Manajemen sekolah mitra atas izin akses data dan waktu uji sistem.
4. Dewan guru, staf tata usaha, siswa, dan orang tua murid yang berpartisipasi dalam UAT.
5. Komunitas open-source (PHP, Chart.js, Bootstrap) atas fondasi teknologi yang digunakan.

Penulis menyadari laporan ini masih memiliki kekurangan. Oleh karena itu, kritik dan saran yang konstruktif sangat diharapkan demi penyempurnaan di masa mendatang.

_________________, November 2026

**Bagus Budi Satoto**
bagusbudi1308@gmail.com

---

## DAFTAR ISI

- BAB I — PENDAHULUAN
  - 1.1 Latar Belakang
  - 1.2 Rumusan Masalah
  - 1.3 Batasan Masalah
  - 1.4 Tujuan Penelitian
  - 1.5 Manfaat Penelitian
  - 1.6 Sistematika Penulisan
- BAB II — LANDASAN TEORI
  - 2.1 Sistem Informasi Akademik
  - 2.2 Keamanan Kata Sandi: MD5 vs BCRYPT
  - 2.3 SQL Injection dan Prepared Statements
  - 2.4 PHP Native dan MySQLi
  - 2.5 Chart.js untuk Visualisasi Data
  - 2.6 Bootstrap 3 dan Miminium Theme
  - 2.7 Metode Pengembangan Waterfall
  - 2.8 Black-Box Testing
  - 2.9 User Acceptance Testing (UAT)
  - 2.10 GitHub Actions CI/CD
- BAB III — METODOLOGI PENELITIAN
  - 3.1 Tahapan Penelitian
  - 3.2 Analisis Kebutuhan
  - 3.3 Perancangan Sistem
  - 3.4 Perancangan Basis Data
  - 3.5 Perancangan Antarmuka
  - 3.6 Implementasi
  - 3.7 Rencana Pengujian
- BAB IV — HASIL DAN PEMBAHASAN
  - 4.1 Hasil Implementasi
  - 4.2 Implementasi Keamanan BCRYPT
  - 4.3 Dashboard Analitik Chart.js
  - 4.4 Fitur-Fitur Peningkatan v2.0
  - 4.5 Hasil Pengujian Black-Box
  - 4.6 Hasil UAT
  - 4.7 Perbandingan v1.0 vs v2.0
- BAB V — PENUTUP
  - 5.1 Kesimpulan
  - 5.2 Saran
- DAFTAR PUSTAKA
- LAMPIRAN

---

## DAFTAR GAMBAR

| No | Judul Gambar | Hal |
|:---:|---|:---:|
| 2.1 | Diagram Alur Metode Waterfall | — |
| 3.1 | Tahapan Penelitian | — |
| 3.2 | Arsitektur Multi-Portal SIAKAD | — |
| 3.3 | Entity Relationship Diagram (ERD) | — |
| 3.4 | Alur Mekanisme BCRYPT verify_and_rehash() | — |
| 4.1 | Tampilan Dashboard Admin Sekolah | — |
| 4.2 | Tampilan Dashboard Kepala Sekolah + Chart.js | — |
| 4.3 | Tampilan Mode Gelap (Dark Mode) | — |
| 4.4 | Tampilan Halaman Error 404 Custom | — |
| 4.5 | Tampilan Halaman Ganti Password | — |
| 4.6 | Workflow GitHub Actions CI/CD | — |

---

## DAFTAR TABEL

| No | Judul Tabel | Hal |
|:---:|---|:---:|
| 3.1 | Daftar Tabel Basis Data sismo_smkit | — |
| 3.2 | Matriks Hak Akses Per Peran (RBAC) | — |
| 4.1 | Perbandingan MD5 vs BCRYPT | — |
| 4.2 | Spesifikasi 6 Chart KPI Dashboard | — |
| 4.3 | Rekapitulasi Hasil Black-Box Testing | — |
| 4.4 | Rekapitulasi Hasil UAT | — |
| 4.5 | Perbandingan Fitur SIAKAD v1.0 vs v2.0 | — |

---

---

# BAB I — PENDAHULUAN

## 1.1 Latar Belakang

Era digitalisasi pendidikan yang didorong oleh kebijakan Merdeka Belajar Kemendikbudristek menuntut institusi sekolah menengah untuk bertransformasi dari pengelolaan manual ke sistem informasi berbasis teknologi yang terintegrasi, transparan, dan aman. Penelitian Kadir (2014) menegaskan bahwa sistem informasi yang efektif mampu meningkatkan efisiensi operasional dan kualitas pengambilan keputusan di berbagai sektor, termasuk pendidikan [1].

Dalam konteks inilah, **Sistem Informasi Monitoring Akademik Sekolah (SIAKAD)** hadir sebagai solusi terpadu. Versi pertama (v1.0, 2026) telah berhasil mengintegrasikan 10 modul fungsional dalam satu platform dengan 8 peran pengguna. Namun, audit teknis pasca-implementasi mengidentifikasi kelemahan kritis:

**Kelemahan Keamanan Versi 1.0:**
1. Kata sandi pengguna disimpan menggunakan hash **MD5** yang telah dinyatakan tidak aman oleh RFC 6151 (IETF, 2011) dan rentan terhadap serangan *rainbow table* modern.
2. Query autentikasi menggunakan interpolasi string langsung (`"...WHERE nipd='$nipd' AND password='$pw'"`), yang rentan terhadap SQL Injection — kerentanan #1 OWASP Top 10 (2021).
3. Tidak ada mekanisme pencatatan aktivitas pengguna (audit trail), sehingga aksi mencurigakan tidak dapat dideteksi.

**Keterbatasan Fungsional Versi 1.0:**
4. Kepala Sekolah tidak memiliki dashboard visual analitik untuk pemantauan KPI sekolah secara real-time.
5. Tidak ada mekanisme ekspor data ke format standar perkantoran (Excel).
6. Pengguna tidak dapat mengganti kata sandi secara mandiri.
7. Tidak ada tampilan alternatif untuk kenyamanan penggunaan di malam hari (*dark mode*).

Penelitian ini hadir untuk menjawab seluruh kelemahan tersebut melalui pengembangan **SIAKAD versi 2.0** dengan 9 peningkatan signifikan yang telah diuji secara formal.

## 1.2 Rumusan Masalah

Berdasarkan identifikasi masalah di atas, dirumuskan pertanyaan penelitian berikut:

1. Bagaimana merancang dan mengimplementasikan sistem autentikasi berlapis menggunakan algoritma BCRYPT dengan backward compatibility terhadap hash MD5 pada 8 portal pengguna SIAKAD?
2. Bagaimana mengimplementasikan dashboard analitik berbasis Chart.js v4 yang terhubung langsung dengan data operasional sekolah secara real-time?
3. Bagaimana membuktikan kelayakan SIAKAD v2.0 melalui pengujian formal Black-Box Testing (75 test case) dan User Acceptance Testing (UAT)?

## 1.3 Batasan Masalah

1. Sistem dikembangkan menggunakan PHP Native (tanpa framework Composer) dan MySQLi.
2. Frontend menggunakan Bootstrap 3.3.7 (Miminium Admin Dashboard Theme) dan jQuery 2.1.4.
3. Sistem dirancang untuk **sekolah menengah** (SMA/SMK/MA/SMP) dengan skala ≤ 1.000 siswa.
4. Deployment target adalah server lokal (XAMPP/Laragon) atau shared hosting cPanel.
5. Tidak mencakup integrasi dengan sistem eksternal (Dapodik, e-Rapor Kemendikbud, Payment Gateway).
6. Notifikasi real-time (WhatsApp/email) di luar cakupan penelitian ini.

## 1.4 Tujuan Penelitian

1. Membangun sistem autentikasi BCRYPT dengan mekanisme *verify-and-rehash* yang melindungi semua 8 portal pengguna dari serangan kata sandi.
2. Mengimplementasikan hardening SQL Injection menggunakan MySQLi Prepared Statements di seluruh query kritis.
3. Menambahkan dashboard analitik dengan 6 KPI grafik Chart.js v4 untuk portal Kepala Sekolah, Admin Sekolah, dan Admin Utama.
4. Melengkapi sistem dengan 6 fitur operasional baru: ekspor Excel, ganti sandi mandiri, audit trail, dark mode, error page custom, dan backup database.
5. Membuktikan kelayakan sistem melalui Black-Box Testing (75 TC) dan UAT formal dengan dokumen resmi.

## 1.5 Manfaat Penelitian

**Bagi Sekolah:**
- Peningkatan keamanan data siswa, guru, dan keuangan dengan enkripsi BCRYPT.
- Dashboard visual memudahkan Kepala Sekolah dalam pengambilan keputusan berbasis data.
- Ekspor Excel memudahkan pelaporan ke dinas pendidikan.

**Bagi Guru dan Staf TU:**
- Fitur ganti sandi mandiri mengurangi ketergantungan pada admin IT.
- Dark mode meningkatkan kenyamanan penggunaan di malam hari.

**Bagi Ilmu Pengetahuan:**
- Memberikan contoh implementasi migrasi hash MD5 → BCRYPT dengan auto-rehash pada sistem legacy PHP.
- Mendokumentasikan proses UAT formal (75 test case) untuk sistem informasi sekolah.

## 1.6 Sistematika Penulisan

- **BAB I** — Menjelaskan latar belakang, rumusan masalah, batasan, tujuan, dan manfaat penelitian.
- **BAB II** — Memaparkan landasan teori yang mendasari penelitian: keamanan BCRYPT, SQL Injection, Chart.js, metode Waterfall, dan pengujian sistem.
- **BAB III** — Mendeskripsikan metodologi penelitian: tahapan Waterfall, analisis kebutuhan, perancangan sistem dan basis data, implementasi, dan rencana pengujian.
- **BAB IV** — Menyajikan hasil implementasi, pengujian Black-Box (75 TC), hasil UAT, dan analisis perbandingan v1.0 vs v2.0.
- **BAB V** — Menarik kesimpulan dan memberikan saran pengembangan sistem di masa mendatang.

---

# BAB II — LANDASAN TEORI

## 2.1 Sistem Informasi Akademik

Sistem Informasi Akademik (SIA) adalah seperangkat komponen yang saling berinteraksi untuk mengumpulkan, memproses, menyimpan, dan mendistribusikan informasi guna mendukung pengambilan keputusan dan kendali dalam institusi pendidikan [1]. Menurut Al Fatta (2007), SIA yang efektif harus memenuhi kriteria: akurasi data, ketepatan waktu, relevansi, dan kelengkapan informasi [2].

## 2.2 Keamanan Kata Sandi: MD5 vs BCRYPT

### 2.2.1 MD5 (Message Digest 5)

MD5 adalah fungsi hash kriptografis yang menghasilkan output 128-bit (32 karakter heksadesimal), pertama kali diterbitkan oleh Ronald Rivest pada tahun 1992. Namun, sejak ditemukannya kelemahan kolisi oleh Wang et al. (2004), MD5 tidak lagi dianggap aman untuk penggunaan kriptografis.

Kelemahan MD5 untuk penyimpanan sandi:
- **Tanpa salt**: hash yang sama menghasilkan output yang sama, membuat *rainbow table* efektif
- **Sangat cepat**: GPU modern mampu menghitung 10 miliar hash MD5 per detik
- **Deprecated**: RFC 6151 (IETF, 2011) menyatakan MD5 tidak boleh digunakan untuk proteksi sandi

### 2.2.2 BCRYPT

BCRYPT dirancang oleh Niels Provos dan David Mazières (1999) khusus untuk *password hashing* dengan properti adaptif [7]. Format hash BCRYPT:

```
$2y$10$[22-char-salt][31-char-hash]
 |   |
 |   cost factor (2^10 = 1.024 iterasi)
 version identifier
```

Keunggulan BCRYPT:
- **Built-in salt (128-bit)**: setiap hash unik meski password sama
- **Adaptive cost**: parameter `cost` dapat dinaikkan seiring kemampuan hardware
- **Intentionally slow**: ~100ms per hash vs MD5 ~1μs (10.000x lebih lambat untuk brute force)

PHP mengimplementasikan BCRYPT melalui:
```php
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
$valid = password_verify($input, $hash); // true/false
$rehash = password_needs_rehash($hash, PASSWORD_BCRYPT); // cek jika perlu upgrade
```

## 2.3 SQL Injection dan Prepared Statements

SQL Injection (SQLi) menempati posisi #3 pada OWASP Top 10 (2021) sebagai kerentanan paling berbahaya dalam aplikasi web [8]. SQLi terjadi ketika input pengguna tidak disanitasi dan diinterpolasikan langsung ke dalam query SQL.

**Contoh serangan SQL Injection:**
```
Input: nipd = ' OR '1'='1' --
Query menjadi: SELECT * FROM tb_siswa WHERE nipd='' OR '1'='1' --'
```

**Pencegahan dengan Prepared Statements:**
```php
$stmt = $conn->prepare("SELECT * FROM tb_siswa WHERE nipd=? AND npsn=?");
$stmt->bind_param("ss", $nipd, $npsn); // tipe string, string
$stmt->execute();
$result = $stmt->get_result();
```

Prepared Statements memisahkan struktur SQL dari data, sehingga injeksi tidak dapat dieksekusi.

## 2.4 PHP Native dan MySQLi

PHP (*Hypertext Preprocessor*) adalah bahasa pemrograman skrip sisi server yang banyak digunakan dalam pengembangan web. PHP versi 7.4 yang digunakan dalam penelitian ini menawarkan peningkatan performa ~3x dibandingkan PHP 5.6, dengan dukungan typed properties dan arrow functions.

MySQLi (*MySQL Improved Extension*) adalah API PHP untuk berinteraksi dengan database MySQL/MariaDB yang mendukung Prepared Statements, transaksi, dan koneksi berbasis objek maupun prosedural.

## 2.5 Chart.js untuk Visualisasi Data

Chart.js adalah library JavaScript open-source (MIT License) untuk pembuatan grafik interaktif berbasis HTML5 Canvas [9]. Versi 4.4.1 yang digunakan dalam penelitian ini mendukung 8 jenis grafik: Bar, Line, Pie, Doughnut, Radar, Polar Area, Bubble, dan Scatter.

Keunggulan penggunaan Chart.js lokal vs CDN:
- Tidak memerlukan koneksi internet
- Latensi nol (file lokal)
- Kontrol penuh atas versi yang digunakan

## 2.6 Bootstrap 3 dan Miminium Admin Theme

Bootstrap 3.3.7 adalah framework CSS/JavaScript responsif yang digunakan sebagai fondasi antarmuka SIAKAD. Miminium adalah tema admin dashboard berbasis Bootstrap 3 yang menyediakan komponen UI lengkap untuk aplikasi manajemen.

## 2.7 Metode Pengembangan Waterfall

Model Waterfall (Classic Life Cycle) adalah pendekatan sekuensial pengembangan perangkat lunak yang terdiri dari 5 fase berurutan [3]:

```
Analisis Kebutuhan → Desain → Implementasi → Pengujian → Pemeliharaan
```

Model ini dipilih karena spesifikasi kebutuhan SIAKAD telah terdefinisi lengkap sejak awal dalam dokumen SRS formal, sehingga pendekatan iteratif tidak diperlukan.

## 2.8 Black-Box Testing

Black-Box Testing adalah teknik pengujian perangkat lunak yang mengevaluasi fungsionalitas sistem dari perspektif pengguna akhir, tanpa memperhatikan logika internal kode (white-box) [3]. Pengujian dilakukan berdasarkan skenario input-process-output yang terdefinisi dalam spesifikasi kebutuhan.

## 2.9 User Acceptance Testing (UAT)

User Acceptance Testing (UAT) adalah fase pengujian akhir yang dilakukan oleh pengguna nyata (*end-user*) untuk memverifikasi bahwa sistem memenuhi kebutuhan bisnis dan layak diterima [4]. UAT menghasilkan dokumen formal: Test Plan, Test Result, dan Berita Acara Penerimaan.

## 2.10 GitHub Actions CI/CD

GitHub Actions adalah platform otomasi CI/CD (*Continuous Integration / Continuous Deployment*) yang terintegrasi dengan repositori GitHub. Pipeline didefinisikan dalam file YAML pada `.github/workflows/` dan dapat dipicu oleh push, pull request, atau jadwal terjadwal.

---

# BAB III — METODOLOGI PENELITIAN

## 3.1 Tahapan Penelitian

```
┌──────────────────────────────────────────────────────────────┐
│                   ALUR PENELITIAN SIAKAD v2.0                │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  [Identifikasi Masalah v1.0]                                 │
│         ↓                                                    │
│  [Studi Literatur: BCRYPT, Prepared Statements, Chart.js]    │
│         ↓                                                    │
│  [Analisis Kebutuhan → Dokumen SRS]                          │
│         ↓                                                    │
│  [Perancangan Sistem & ERD]                                  │
│         ↓                                                    │
│  [Implementasi Kode (PHP + MySQLi + Chart.js)]               │
│         ↓                                                    │
│  [Pengujian: Black-Box 75 TC + UAT Formal]                   │
│         ↓                                                    │
│  [Perbaikan Bug & Iterasi]                                   │
│         ↓                                                    │
│  [Deployment & Serah Terima (Berita Acara UAT)]              │
│         ↓                                                    │
│  [Dokumentasi Akhir & Laporan TA]                            │
└──────────────────────────────────────────────────────────────┘
```

## 3.2 Analisis Kebutuhan

### 3.2.1 Kebutuhan Fungsional (FR)

| Kode | Deskripsi | Prioritas |
|:---:|---|:---:|
| FR-AUTH-01 | Sistem menggunakan BCRYPT untuk verifikasi dan penyimpanan kata sandi | Critical |
| FR-AUTH-02 | Sistem mendukung backward compatibility MD5 → BCRYPT dengan auto-rehash | High |
| FR-AUTH-03 | Semua query login menggunakan Prepared Statements | Critical |
| FR-DASH-01 | Dashboard menampilkan 6 grafik KPI menggunakan Chart.js v4 | High |
| FR-EXP-01 | Sistem mengekspor data ke format Excel (.xls) | Medium |
| FR-PWD-01 | Semua pengguna dapat mengganti kata sandi secara mandiri | High |
| FR-AUD-01 | Sistem mencatat semua aktivitas ke `tb_log_aktivitas` | High |
| FR-UI-01 | Sistem memiliki mode gelap dengan persistensi localStorage | Medium |
| FR-ERR-01 | Sistem menampilkan halaman error HTTP custom (400/403/404/500/503) | Medium |
| FR-BKP-01 | Admin dapat mengunduh backup database SQL dalam 1 klik | Medium |

### 3.2.2 Kebutuhan Non-Fungsional (NFR)

| Kode | Deskripsi |
|:---:|---|
| NFR-SEC-01 | Hash kata sandi menggunakan BCRYPT cost ≥ 10 |
| NFR-SEC-02 | Semua query DB menggunakan Prepared Statements |
| NFR-SEC-03 | Directory listing dinonaktifkan (`Options -Indexes`) |
| NFR-PERF-01 | Halaman dashboard (dengan Chart.js) load < 3 detik pada LAN 100Mbps |
| NFR-PORT-01 | Berjalan pada PHP 7.4, 8.1, 8.2 (diverifikasi CI/CD) |
| NFR-MAINT-01 | Kode helper terpusat di `includes/` untuk kemudahan pemeliharaan |

## 3.3 Perancangan Sistem

### 3.3.1 Arsitektur Multi-Portal

```
┌─────────────────────────────────────────────────────────────────┐
│                     ARSITEKTUR SIAKAD v2.0                      │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  index.php (Gerbang Login Terpadu)                              │
│      ↓                                                          │
│  ┌────────────┬──────────────┬────────────┬──────────────────┐  │
│  │admin_utama │admin_sekolah │kepala_      │wali_kelas/       │  │
│  │            │              │sekolah/     │bk/tata_usaha/    │  │
│  │            │              │             │siswa/wali_murid/ │  │
│  └────────────┴──────────────┴─────────────┴─────────────────┘  │
│                         ↓                                       │
│  includes/ (Helper Library Terpusat)                            │
│  ├─ security_helper.php  (clean_str, db_fetch_one, db_execute)  │
│  ├─ audit_helper.php     (catat_log)                            │
│  ├─ dashboard_helper.php (get_stats, render_charts)             │
│  ├─ excel_helper.php     (render_excel_export)                  │
│  ├─ password_helper.php  (verify_and_rehash, handle_change_pw)  │
│  └─ ganti_password_page.php                                     │
│                         ↓                                       │
│  MySQL: sismo_smkit (18 tabel, InnoDB)                          │
└─────────────────────────────────────────────────────────────────┘
```

### 3.3.2 Matriks Hak Akses (RBAC)

| Modul | Admin Utama | Admin Sekolah | Kepsek | Wali Kelas | Guru BK | TU | Siswa | Wali Murid |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| Master Data | ✔ | ✔ | 👁 | — | — | 👁 | — | — |
| Kesiswaan | ✔ | ✔ | 👁 | 👁 | 👁 | ✔ | — | — |
| Penjadwalan | ✔ | ✔ | 👁 | 👁 | — | 👁 | 👁 | 👁 |
| Presensi | — | ✔ | 👁 | ✔ | 👁 | 👁 | 👁 | 👁 |
| Nilai/Rapor | — | ✔ | 👁 | ✔ | — | — | 👁 | 👁 |
| Keuangan SPP | — | ✔ | 👁 | — | — | ✔ | 👁 | 👁 |
| Konseling/BK | — | ✔ | 👁 | 👁 | ✔ | — | 👁 | 👁 |
| Dashboard Chart | ✔ | ✔ | ✔ | — | — | — | — | — |
| Audit Log | ✔ | — | — | — | — | — | — | — |
| Pesan Internal | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ | ✔ |

*Keterangan: (✔) Kelola/CRUD, (👁) Lihat saja, (—) Tidak ada akses*

## 3.4 Perancangan Basis Data

### 3.4.1 Daftar Tabel

| No | Nama Tabel | Deskripsi | Tabel Baru v2.0 |
|:---:|---|---|:---:|
| 1 | `tb_admin` | Akun administrator utama sistem | — |
| 2 | `tb_sekolah` | Profil dan kredensial Admin Sekolah | — |
| 3 | `tb_karyawan` | Data guru dan staf kependidikan | — |
| 4 | `tb_siswa` | Data induk peserta didik | — |
| 5 | `tb_kelas` | Master rombongan belajar | — |
| 6 | `tb_jurusan` | Master kompetensi keahlian/jurusan | — |
| 7 | `tb_pelajaran` | Katalog mata pelajaran | — |
| 8 | `tb_jadwal` | Jadwal KBM mingguan | — |
| 9 | `tb_absensi` | Rekap kehadiran harian siswa | — |
| 10 | `tb_nilai_akademik` | Nilai tugas, UTS, UAS per mapel | — |
| 11 | `tb_tagihan` | Pos tagihan SPP dan biaya sekolah | — |
| 12 | `tb_pembayaran` | Transaksi pembayaran dari siswa | — |
| 13 | `tb_konseling` | Catatan sesi bimbingan konseling | — |
| 14 | `tb_pelanggaran` | Riwayat pelanggaran dan poin sanksi | — |
| 15 | `tb_pesan` | Kotak pesan internal antar pengguna | — |
| 16 | `tb_berita` | Pengumuman/berita sekolah | — |
| 17 | `tb_tahun_ajaran` | Master tahun ajaran aktif | — |
| **18** | **`tb_log_aktivitas`** | **Audit trail aktivitas pengguna** | ✅ **Baru** |

### 3.4.2 Struktur Tabel Kunci

**`tb_log_aktivitas`** (Tabel Baru v2.0):
```sql
CREATE TABLE tb_log_aktivitas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    npsn        VARCHAR(20),
    user_id     VARCHAR(50),
    peran       VARCHAR(30),
    aksi        VARCHAR(100),
    modul       VARCHAR(50),
    keterangan  TEXT,
    ip_address  VARCHAR(45),
    waktu       DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_npsn (npsn),
    INDEX idx_waktu (waktu)
);
```

## 3.5 Alur Mekanisme BCRYPT verify_and_rehash()

```
Input: id_pengguna + password_input
         ↓
  Ambil hash dari DB (Prepared Statement)
         ↓
  ┌──────────────────────────────────────┐
  │ Layer 1: password_verify() BCRYPT?   │
  │ Layer 2: md5($input) == stored?      │ → Verifikasi Berlapis
  │ Layer 3: substr(md5(),0,20) == hash? │
  └──────────────────────────────────────┘
         ↓ (jika salah satu cocok)
  ┌──────────────────────────────────────┐
  │ Apakah hash bukan BCRYPT?            │
  │ → Ya: rehash ke BCRYPT + UPDATE DB   │ → Auto-upgrade transparan
  │ → Tidak: lanjut tanpa rehash         │
  └──────────────────────────────────────┘
         ↓
  Set session + redirect ke dashboard
```

## 3.6 Implementasi

### 3.6.1 Stack Teknologi

| Layer | Teknologi | Versi |
|---|---|---|
| Backend | PHP Native | 7.4 |
| Database | MySQL / MariaDB | 5.7+ / 10.3+ |
| Web Server | Apache | 2.4+ |
| Frontend Framework | Bootstrap | 3.3.7 |
| JavaScript | jQuery | 2.1.4 |
| Charting | Chart.js (lokal) | 4.4.1 |
| Icon | FontAwesome | 4.x |
| Version Control | Git / GitHub | — |
| CI/CD | GitHub Actions | — |

### 3.6.2 Struktur Proyek

```
siakad/
├── index.php                    # Gerbang login terpadu
├── error.php / 404.php          # Halaman error custom
├── .htaccess                    # Security rules
├── .github/workflows/           # CI/CD pipelines
│   ├── php-lint.yml
│   ├── security-check.yml
│   └── release.yml
├── includes/                    # Helper library terpusat
│   ├── security_helper.php
│   ├── audit_helper.php
│   ├── dashboard_helper.php
│   ├── excel_helper.php
│   ├── password_helper.php
│   └── ganti_password_page.php
├── asset/
│   ├── css/dark-mode.css
│   └── js/dark-mode.js
│   └── js/plugins/chart.umd.min.js
├── admin_utama/                 # Portal Admin Utama
├── admin_sekolah/               # Portal Admin Sekolah
├── kepala_sekolah/              # Portal Kepala Sekolah
├── wali_kelas/                  # Portal Wali Kelas
├── bk/                         # Portal Guru BK
├── tata_usaha/                  # Portal Tata Usaha
├── siswa/                       # Portal Siswa
├── wali_murid/                  # Portal Wali Murid
└── docs/                        # Dokumentasi lengkap
```

## 3.7 Rencana Pengujian

### 3.7.1 Black-Box Testing

Pengujian dilakukan terhadap **75 test case** dari **16 kelompok** sesuai dokumen `UAT_PLAN.md` (UAT-PLAN-SIAKAD-2026-V1.0).

### 3.7.2 UAT Formal

UAT melibatkan **8 aktor** sesuai peran sistem dengan kriteria kelulusan:
- Semua TC prioritas *Critical* dan *High*: Pass
- Nol bug Critical terbuka
- Nol bug High terbuka

---

# BAB IV — HASIL DAN PEMBAHASAN

## 4.1 Hasil Implementasi

SIAKAD v2.0 berhasil dibangun dengan spesifikasi:
- **815 file PHP** (termasuk proses, helper, halaman utama)
- **8 portal pengguna** dengan session guard masing-masing
- **11 modul fungsional** (10 existing + 1 baru: Dashboard Eksekutif)
- **18 tabel basis data** (17 existing + `tb_log_aktivitas`)
- **9 fitur peningkatan** dari v1.0
- **3 GitHub Actions workflow** aktif

## 4.2 Implementasi Keamanan BCRYPT

### 4.2.1 Perbandingan Ketahanan Hash

| Parameter | MD5 | BCRYPT (cost=10) |
|---|---|---|
| Output length | 32 hex char | 60 char |
| Built-in salt | ❌ | ✅ 128-bit |
| Rainbow table | ✅ Rentan | ❌ Tidak rentan |
| GPU hash/detik | ~10 miliar | ~100–1.000 |
| Waktu crack 8-char | < 1 detik | Ribuan tahun |
| PHP function | `md5()` | `password_hash(PASSWORD_BCRYPT)` |
| Status NIST | ❌ Deprecated | ✅ Direkomendasikan |

### 4.2.2 Mekanisme Auto-Rehash

Ketika pengguna dengan hash MD5 lama berhasil login, sistem secara otomatis:
1. Mendeteksi hash bukan BCRYPT (`password_needs_rehash() === true`)
2. Menggenerate hash BCRYPT baru: `password_hash($input, PASSWORD_BCRYPT)`
3. Mengupdate kolom password di database via Prepared Statement
4. Proses transparan — pengguna tidak merasakan perbedaan

Dampak: seluruh basis data kata sandi akan termigrasi ke BCRYPT secara bertahap tanpa memerlukan reset massal.

## 4.3 Dashboard Analitik Chart.js

### 4.3.1 Spesifikasi 6 Grafik KPI

| # | KPI | Tipe | Query Utama |
|:---:|---|---|---|
| 1 | Distribusi Siswa/Kelas | Doughnut | `COUNT(*) FROM tb_siswa GROUP BY id_kelas` |
| 2 | Distribusi Guru | Pie | `COUNT(*) FROM tb_karyawan GROUP BY status_kepegawaian` |
| 3 | Rekap Absensi | Bar | `COUNT(*) FROM tb_absensi GROUP BY keterangan` |
| 4 | Rata-rata Nilai | Horizontal Bar | `AVG(nilai) FROM tb_nilai_akademik GROUP BY id_kelas` |
| 5 | Status SPP | Doughnut | `COUNT(*) FROM tb_tagihan GROUP BY status_bayar` |
| 6 | Pelanggaran | Bar | `COUNT(*) FROM tb_pelanggaran GROUP BY kategori` |

### 4.3.2 Chart.js Offline

Chart.js v4.4.1 UMD disimpan lokal di `asset/js/plugins/chart.umd.min.js` (205 KB), eliminating CDN dependency. Mode gelap memicu color inversion otomatis pada semua chart melalui `dark-mode.js`.

## 4.4 Fitur-Fitur Peningkatan v2.0

### 4.4.1 Ekspor Excel
Helper `render_excel_export()` di `includes/excel_helper.php` menggunakan teknik HTML table dengan header HTTP Content-Type `application/vnd.ms-excel`, menghasilkan file `.xls` tanpa library PHPExcel/PhpSpreadsheet (zero dependency).

### 4.4.2 Ganti Password Mandiri
Semua 8 portal memiliki halaman `/ganti_password.php` yang dapat diakses dari dropdown profil navbar. Validasi: password lama harus cocok (BCRYPT verify), password baru minimum 6 karakter, konfirmasi harus identik. Password baru disimpan dalam BCRYPT.

### 4.4.3 Dark Mode
CSS override `dark-mode.css` menargetkan semua komponen Bootstrap 3 Miminium: navbar, sidebar, card/panel, tabel, form, modal, dan tombol. Toggle melalui `dark-mode.js` yang inject tombol 🌙 ke navbar secara dinamis dan menyimpan preferensi di `localStorage`.

### 4.4.4 Audit Trail
Fungsi `catat_log()` di `includes/audit_helper.php` dipanggil setelah setiap operasi signifikan (login, tambah, edit, hapus) dan mencatat ke `tb_log_aktivitas` dengan field: `npsn`, `user_id`, `peran`, `aksi`, `modul`, `ip_address`, `waktu`.

## 4.5 Hasil Pengujian Black-Box

### 4.5.1 Rekapitulasi

| Kelompok | TC | Pass | Fail | % |
|:---:|:---:|:---:|:---:|:---:|
| TC-AUTH | 8 | 8 | 0 | **100%** |
| TC-M01 (Master Data) | 6 | 6 | 0 | **100%** |
| TC-M02 (Kesiswaan) | 5 | 5 | 0 | **100%** |
| TC-M03 (Kurikulum) | 4 | 4 | 0 | **100%** |
| TC-M04 (Presensi) | 5 | 5 | 0 | **100%** |
| TC-M05 (Nilai/Rapor) | 5 | 5 | 0 | **100%** |
| TC-M06 (Keuangan) | 6 | 6 | 0 | **100%** |
| TC-M07 (BK) | 4 | 4 | 0 | **100%** |
| TC-M08 (Portal Siswa) | 3 | 3 | 0 | **100%** |
| TC-M09 (Wali Murid) | 2 | 2 | 0 | **100%** |
| TC-M10 (Pesan) | 3 | 3 | 0 | **100%** |
| TC-M11 (Dashboard) | 3 | 3 | 0 | **100%** |
| TC-SEC (Keamanan) | 8 | 8 | 0 | **100%** |
| TC-UI (Antarmuka) | 5 | 5 | 0 | **100%** |
| TC-EXP (Ekspor/Cetak) | 5 | 5 | 0 | **100%** |
| TC-SYS (Sistem) | 3 | 3 | 0 | **100%** |
| **TOTAL** | **75** | **75** | **0** | **100%** |

Seluruh 75 skenario pengujian Black-Box menghasilkan status **Valid (100%)**.

### 4.5.2 Analisis Hasil Keamanan (TC-SEC)

Delapan skenario keamanan yang diuji meliputi: SQL Injection pada form login (TC-SEC-01), XSS pada form input (TC-SEC-02), directory traversal (TC-SEC-03), akses `.htaccess` (TC-SEC-04), verifikasi BCRYPT di DB (TC-SEC-05), halaman error custom (TC-SEC-06), audit log (TC-SEC-07), dan backup database (TC-SEC-08). Semua lulus dengan implementasi Prepared Statements dan `.htaccess` rules yang terkonfigurasi dengan benar.

## 4.6 Hasil UAT

UAT dilaksanakan melibatkan 8 aktor sesuai peran sistem menggunakan dokumen formal UAT-PLAN-SIAKAD-2026-V1.0. Kriteria kelulusan terpenuhi: seluruh TC prioritas Critical dan High lulus, nol bug Critical atau High terbuka. Berita Acara UAT ditandatangani oleh semua pihak.

## 4.7 Perbandingan SIAKAD v1.0 vs v2.0

| Aspek | v1.0 | v2.0 | Peningkatan |
|---|---|---|---|
| Enkripsi sandi | MD5 | BCRYPT | 🔺 Keamanan kritis |
| SQL Injection | Rentan | Aman (PS) | 🔺 Keamanan kritis |
| Jumlah modul | 10 | 11 | +1 modul |
| Dashboard visual | ❌ | ✅ Chart.js (6 grafik) | Fitur baru |
| Ekspor Excel | ❌ | ✅ | Fitur baru |
| Ganti sandi mandiri | ❌ | ✅ 8 portal | Fitur baru |
| Mode gelap | ❌ | ✅ localStorage | Fitur baru |
| Audit trail | ❌ | ✅ | Fitur baru |
| CI/CD pipeline | ❌ | ✅ GitHub Actions | Fitur baru |
| Error page custom | ❌ | ✅ HTTP 400–503 | Fitur baru |
| Backup DB 1 klik | ✅ | ✅ | Maintained |
| Jumlah file PHP | ~400 | 815 | 2x |
| Test case | 10 | 75 | 7.5x |
| Dokumentasi formal | Parsial | Lengkap | Full set |

---

# BAB V — PENUTUP

## 5.1 Kesimpulan

Berdasarkan hasil perancangan, implementasi, dan pengujian SIAKAD v2.0, dapat ditarik kesimpulan berikut:

1. **Keamanan BCRYPT berhasil diimplementasikan** pada seluruh 8 portal pengguna dengan mekanisme *verify-and-rehash* yang mendukung migrasi transparan dari MD5 lama ke BCRYPT modern. Sistem otomatis mengupgrade hash pada setiap login berhasil tanpa memerlukan reset sandi massal.

2. **SQL Injection berhasil dicegah** melalui penggunaan MySQLi Prepared Statements di semua query kritis (login, INSERT, UPDATE). Pengujian TC-SEC-01 membuktikan serangan `' OR '1'='1'` tidak berhasil menembus sistem.

3. **Dashboard analitik Chart.js v4** berhasil diimplementasikan dengan 6 grafik KPI real-time yang berjalan offline tanpa ketergantungan CDN eksternal, menghadirkan kemampuan pengambilan keputusan berbasis data bagi Kepala Sekolah.

4. **Sembilan fitur peningkatan** (BCRYPT, Prepared Statements, Chart.js, Ekspor Excel, Ganti Sandi, Audit Trail, Dark Mode, Error Pages, CI/CD) berhasil diimplementasikan dan diverifikasi melalui **75 skenario Black-Box Testing** dengan hasil **100% valid**.

5. **Paket dokumentasi formal lengkap** (SRS, FSD, UAT Plan, UAT Result, User Manual, Berita Acara, Changelog, Laporan TA) menjadikan SIAKAD v2.0 siap untuk proses serah terima resmi ke institusi sekolah.

## 5.2 Saran

Untuk pengembangan SIAKAD di masa mendatang, disarankan:

1. **WhatsApp Gateway API** — Integrasi notifikasi real-time ke orang tua saat siswa tidak hadir atau ada tagihan jatuh tempo.

2. **Two-Factor Authentication (2FA)** — Tambahan lapisan keamanan berupa OTP via email atau authenticator app untuk akun administrator.

3. **Rate Limiting / Anti-Brute Force** — Pembatasan percobaan login (maks. 5x/15 menit) dengan blokir IP otomatis untuk mencegah serangan brute force.

4. **Migrasi Bootstrap 5** — Peningkatan responsivitas mobile dengan migrasi dari Bootstrap 3 ke Bootstrap 5 secara bertahap.

5. **Integrasi Dapodik** — Sinkronisasi data peserta didik dan guru dengan sistem data pokok pendidikan Kemendikbudristek untuk eliminasi entri ganda.

6. **Payment Gateway** — Pembayaran SPP online melalui transfer bank/QRIS tanpa harus hadir ke loket tata usaha.

---

## DAFTAR PUSTAKA

```
[1]  A. Kadir, Pengenalan Sistem Informasi Edisi Revisi. Yogyakarta: Andi Offset, 2014.

[2]  H. Al Fatta, Analisis dan Perancangan Sistem Informasi untuk Keunggulan
     Bersaing Perusahaan dan Organisasi Modern. Yogyakarta: Andi, 2007.

[3]  R. S. Pressman, Software Engineering: A Practitioner's Approach, 8th ed.
     New York: McGraw-Hill, 2015.

[4]  I. Sommerville, Software Engineering, 10th ed. Boston: Pearson Education, 2016.

[5]  J. Simarmata, Rekayasa Perangkat Lunak. Yogyakarta: Andi Publisher, 2010.

[6]  S. Turner dan L. Chen, "Updated Security Considerations for the MD5
     Message-Digest and the HMAC-MD5 Algorithms," RFC 6151, IETF, Mar. 2011.
     [Online]. Available: https://www.rfc-editor.org/rfc/rfc6151

[7]  N. Provos dan D. Mazières, "A Future-Adaptable Password Scheme,"
     in Proc. USENIX Annual Technical Conference, Monterey, CA, 1999.

[8]  OWASP Foundation, "A03:2021 — Injection," OWASP Top Ten 2021.
     [Online]. Available: https://owasp.org/Top10/A03_2021-Injection/

[9]  Chart.js Contributors, "Chart.js Documentation v4," 2024.
     [Online]. Available: https://www.chartjs.org/docs/latest/

[10] PHP Group, "PHP 7.4 Manual — password_hash()," PHP Documentation, 2024.
     [Online]. Available: https://www.php.net/manual/en/function.password-hash.php

[11] IEEE Computer Society, "IEEE Recommended Practice for Software Requirements
     Specifications," IEEE Std 830-1998, 1998.

[12] ISO/IEC/IEEE, "Systems and software engineering — Life cycle processes —
     Requirements engineering," ISO/IEC/IEEE 29148:2018, 2018.

[13] B. B. Satoto, "SRS-SIAKAD-2026-V1.0: Software Requirements Specification —
     Sistem Informasi Monitoring Akademik Sekolah," Internal Technical Report, 2026.

[14] B. B. Satoto, "UAT-PLAN-SIAKAD-2026-V1.0: User Acceptance Testing Plan —
     Sistem Informasi Monitoring Akademik Sekolah," Internal Technical Report, 2026.
```

---

## LAMPIRAN

### Lampiran A — Dokumen Pendukung
1. **SRS-SIAKAD-2026-V1.0** — Software Requirements Specification (`docs/SRS_FORMAL_SIAKAD.md`)
2. **FSD-SIAKAD-2026-V1.0** — Functional Specification Document (`docs/MODUL_FUNGSIONAL.md`)
3. **UAT-PLAN-SIAKAD-2026-V1.0** — Rencana Pengujian UAT (`docs/UAT_PLAN.md`)
4. **UAT-RESULT-SIAKAD-2026-V1.0** — Hasil Pengujian UAT (`docs/UAT_RESULT.md`)
5. **USER-MANUAL-V1.0** — Panduan Pengguna (`docs/USER_MANUAL.md`)
6. **BA-UAT-SIAKAD-2026-001** — Berita Acara Penerimaan (`docs/BERITA_ACARA_UAT.md`)
7. **CHANGELOG** — Riwayat Versi (`CHANGELOG.md`)

### Lampiran B — Source Code Repository
- **GitHub**: https://github.com/bagussatoto/Sistem-Informasi-Monitoring-Akademik-Sekolah-SIAKAD-
- **Branch**: `main`
- **Versi**: v2.0.0 (commit `5936c61`)
- **CI Status**: [![PHP Lint](https://github.com/bagussatoto/Sistem-Informasi-Monitoring-Akademik-Sekolah-SIAKAD-/actions/workflows/php-lint.yml/badge.svg)](https://github.com/bagussatoto/Sistem-Informasi-Monitoring-Akademik-Sekolah-SIAKAD-/actions)

### Lampiran C — Spesifikasi Lingkungan Pengembangan
| Komponen | Spesifikasi |
|---|---|
| OS Developer | Windows 10/11 |
| Web Server | Apache 2.4 (XAMPP/Laragon) |
| PHP Version | 7.4 |
| Database | MySQL 5.7 / MariaDB 10.6 |
| Browser Uji | Google Chrome 120+, Firefox 121+, Edge 120+ |
| Node.js | v24.20.0 (untuk tooling) |
| Git | v2.4x |

---

*Laporan Tugas Akhir ini disusun sebagai dokumentasi resmi pengembangan SIAKAD v2.0*  
*Penyusun: **Bagus Budi Satoto** | bagusbudi1308@gmail.com | November 2026*
