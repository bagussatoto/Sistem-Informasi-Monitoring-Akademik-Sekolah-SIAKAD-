# Rancang Bangun Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) Berbasis Web dengan Penerapan Keamanan BCRYPT dan Arsitektur Multi-Peran

**Bagus Budi Satoto**  
*Web Developer / Lead Software Engineer*  
Email Korespondensi: bagusbudi1308@gmail.com

---

> **Versi Dokumen**: v2.0.0 | **Diperbarui**: 29 November 2026  
> **Referensi**: SRS-SIAKAD-2026-V1.0, UAT-PLAN-SIAKAD-2026-V1.0

---

## ABSTRAK

Pengelolaan kegiatan akademik di tingkat sekolah menengah sering kali dihadapkan pada kendala disintegrasi data, mulai dari pencatatan presensi yang lambat, rekapitulasi nilai rapor yang rentan selisih pembobotan, penatausahaan tagihan sumbangan pembinaan pendidikan (SPP) yang terpisah, hingga lemahnya keamanan sistem autentikasi berbasis hash MD5 yang telah usang. Penelitian ini bertujuan untuk merancang dan membangun **Sistem Informasi Monitoring Akademik Sekolah (SIAKAD / SISMO) versi 2.0** berbasis web terintegrasi yang mendukung 8 tingkat hak akses pengguna (*multi-role authentication*), yaitu Admin Utama, Admin Sekolah, Kepala Sekolah, Wali Kelas, Guru BK, Tata Usaha, Siswa, dan Wali Murid. Pengembangan sistem versi 2.0 menambahkan 9 peningkatan signifikan dibandingkan versi sebelumnya, meliputi: (1) upgrade enkripsi kata sandi dari MD5 ke algoritma BCRYPT dengan mekanisme *auto-rehash* dan backward compatibility; (2) hardening SQL Injection menggunakan MySQLi Prepared Statements; (3) dashboard analitik berbasis Chart.js v4; (4) ekspor data ke format Microsoft Excel; (5) fitur ganti kata sandi mandiri (*self-service*) di seluruh 8 portal; (6) halaman error HTTP custom; (7) mode tampilan gelap (*dark mode*); (8) log aktivitas / audit trail; serta (9) pipeline CI/CD otomatis via GitHub Actions. Pengujian fungsional menggunakan metode *Black-Box Testing* terhadap 75 skenario dari 16 kelompok pengujian, dan pengujian penerimaan pengguna melalui *User Acceptance Testing* (UAT) formal. Hasil pengujian menunjukkan bahwa seluruh fungsi kritis berjalan valid, dengan tingkat keamanan sistem yang meningkat signifikan setelah migrasi ke BCRYPT.

**Kata Kunci**: *SIAKAD, Monitoring Akademik, BCRYPT, Multi-Role Authentication, Metode Waterfall, Black-Box Testing, UAT, Chart.js, Dark Mode.*

---

## ABSTRACT

*The management of academic activities in secondary educational institutions frequently encounters data disintegration problems, including manual attendance recording, grading discrepancies, decoupled tuition fee administration, and critically, the use of obsolete MD5 hash-based authentication that is vulnerable to precomputed rainbow table attacks. This research designs and implements School Academic Monitoring Information System (SIAKAD / SISMO) version 2.0 — an integrated web-based platform supporting 8-level multi-role authentication comprising Super Admin, School Admin, Principal, Homeroom Teachers, Counselors, Administrative Staff, Students, and Parents. Version 2.0 introduces 9 major enhancements over its predecessor: (1) password encryption upgrade from MD5 to BCRYPT with auto-rehash and backward compatibility; (2) SQL Injection hardening via MySQLi Prepared Statements; (3) Chart.js v4 analytics dashboard; (4) Microsoft Excel data export; (5) self-service password change across all 8 portals; (6) custom HTTP error pages; (7) dark mode UI theme; (8) activity log / audit trail; and (9) automated CI/CD pipeline via GitHub Actions. Functional verification was conducted using Black-Box Testing across 75 test cases in 16 test groups, complemented by a formal User Acceptance Testing (UAT) protocol. Results confirm that all critical functional requirements are fully satisfied, with a measurably improved security posture following BCRYPT migration.*

**Keywords**: *Academic Information System, BCRYPT Security, Multi-Role Authentication, Waterfall Methodology, Black-Box Testing, UAT, Chart.js, Dark Mode.*

---

## 1. PENDAHULUAN

### 1.1 Latar Belakang

Pemanfaatan teknologi informasi pada sektor pendidikan telah menjadi pilar utama dalam meningkatkan efisiensi tata kelola sekolah dan kualitas proses kegiatan belajar mengajar [1]. Namun, pada praktiknya di banyak institusi sekolah menengah, pengelolaan administrasi kesiswaan masih dikerjakan secara parsial dan terpisah [2].

Versi awal SIAKAD (v1.0) berhasil mengintegrasikan 10 modul fungsional dalam satu platform, namun meninggalkan sejumlah celah teknis krusial:

1. **Kelemahan Keamanan Autentikasi**: Sistem v1.0 menggunakan hash MD5 untuk penyimpanan kata sandi. MD5 telah dinyatakan *broken* secara kriptografis oleh NIST dan rentan terhadap serangan *rainbow table* dan *brute force* GPU modern [6].
2. **SQL Injection**: Query autentikasi menggunakan interpolasi string langsung tanpa parameterisasi, membuka celah injeksi SQL yang kritis.
3. **Keterbatasan Visibilitas Data**: Kepala Sekolah tidak memiliki dashboard analitik visual untuk pengambilan keputusan berbasis data.
4. **Ketergantungan Administrasi**: Tidak ada mekanisme ekspor data ke format standar perkantoran maupun fitur penggantian kata sandi mandiri.

Penelitian ini hadir sebagai respons terhadap keterbatasan tersebut, menghadirkan SIAKAD v2.0 dengan keamanan berlapis dan fitur operasional yang diperluas.

### 1.2 Rumusan Masalah

1. Bagaimana merancang sistem autentikasi yang aman dengan algoritma BCRYPT dan mekanisme migrasi kata sandi MD5 secara transparan?
2. Bagaimana mengimplementasikan dashboard analitik visual berbasis Chart.js yang terintegrasi dengan data operasional sekolah secara real-time?
3. Bagaimana memastikan kelayakan sistem melalui pengujian formal UAT dengan 75 skenario uji terstandar?

### 1.3 Tujuan Penelitian

1. Membangun sistem autentikasi berlapis dengan BCRYPT + backward compatibility MD5 pada 8 portal pengguna.
2. Mengimplementasikan 9 fitur peningkatan signifikan dibandingkan SIAKAD v1.0.
3. Melaksanakan pengujian formal UAT dengan dokumen plan, result, dan berita acara terstandar.

---

## 2. KAJIAN PUSTAKA DAN LANDASAN TEORI

### 2.1 Keamanan Kata Sandi: MD5 vs BCRYPT

Algoritma MD5 (*Message Digest 5*) yang diterbitkan pada tahun 1992 telah resmi dinyatakan tidak aman untuk penggunaan kriptografis oleh RFC 6151 [7]. Serangan *rainbow table* mampu membalikkan hash MD5 umum dalam hitungan detik menggunakan basis data pra-kalkulasi.

BCRYPT, yang didesain oleh Niels Provos dan David Mazières (1999), dirancang khusus untuk *password hashing* dengan properti unggul [8]:
- **Adaptive cost factor**: parameter `cost` dapat dinaikkan seiring peningkatan kemampuan hardware
- **Built-in salt**: setiap hash mengandung salt unik 128-bit, menghilangkan efektivitas rainbow table
- **Intentionally slow**: waktu komputasi ~100ms vs MD5 yang ~1μs, mempersulit serangan brute force massal

PHP mengimplementasikan BCRYPT melalui fungsi `password_hash($password, PASSWORD_BCRYPT)` dan diverifikasi dengan `password_verify($input, $hash)`.

### 2.2 SQL Injection dan Prepared Statements

SQL Injection adalah kerentanan OWASP Top-10 yang terjadi ketika input pengguna diinterpolasi langsung ke dalam query SQL [9]. MySQLi Prepared Statements memisahkan struktur query dari data input, sehingga injeksi tidak dapat dieksekusi:

```php
// Rentan (v1.0):
$sql = "SELECT * FROM tb_siswa WHERE nipd='$nipd' AND password='$pw'";

// Aman (v2.0 - Prepared Statement):
$stmt = $conn->prepare("SELECT * FROM tb_siswa WHERE nipd=? AND npsn=?");
$stmt->bind_param("ss", $nipd, $npsn);
$stmt->execute();
```

### 2.3 Visualisasi Data dengan Chart.js

Chart.js adalah library JavaScript open-source (lisensi MIT) untuk pembuatan grafik interaktif berbasis HTML5 Canvas [10]. Versi 4.x (digunakan dalam SIAKAD v2.0) mendukung 8 jenis grafik dengan API yang fleksibel dan ukuran bundle UMD sebesar ~205 KB (tanpa dependensi eksternal CDN).

### 2.4 Metode Pengembangan: Waterfall

Penelitian ini menggunakan model *Classic Life Cycle* (Waterfall) menurut Pressman [5], yang terdiri dari tahapan sekuensial: Analisis Kebutuhan → Desain → Implementasi → Pengujian → Pemeliharaan. Model ini dipilih karena spesifikasi kebutuhan telah didefinisikan secara lengkap dalam dokumen SRS formal (SRS-SIAKAD-2026-V1.0).

---

## 3. METODOLOGI PENELITIAN

```
┌──────────────────────────────────────────────────────────┐
│            TAHAPAN PENGEMBANGAN WATERFALL v2.0           │
├──────────────────────────────────────────────────────────┤
│ 1. Analisis Kebutuhan                                    │
│    └─ Gap analysis v1.0 → v2.0, SRS IEEE 830            │
│ 2. Desain Sistem & Basis Data                            │
│    └─ ERD 16 tabel, arsitektur multi-role, UI mockup     │
│ 3. Implementasi                                          │
│    └─ PHP Native + MySQLi, 9 modul baru, CI/CD           │
│ 4. Pengujian                                             │
│    └─ Black-Box (75 TC) + UAT formal (16 kelompok)       │
│ 5. Deployment & Pemeliharaan                             │
│    └─ XAMPP/Laragon on-premise, GitHub Actions CI        │
└──────────────────────────────────────────────────────────┘
```

### 3.1 Analisis Kebutuhan

Analisis dilakukan dengan metode *gap analysis* antara SIAKAD v1.0 dan kebutuhan baru yang teridentifikasi melalui evaluasi keamanan (security audit) dan umpan balik pengguna. Hasilnya dirumuskan dalam dokumen SRS-SIAKAD-2026-V1.0 yang mencakup 11 modul fungsional dan 8 peran pengguna.

### 3.2 Perancangan Sistem

Basis data relasional `sismo_smkit` terdiri dari **18 tabel** (bertambah 2 dari v1.0):

| Tabel Baru v2.0 | Fungsi |
|---|---|
| `tb_log_aktivitas` | Audit trail: mencatat aksi, modul, waktu, dan IP pengguna |

Tabel existing mendapat kolom tambahan untuk mendukung BCRYPT backward-compatibility tracking.

### 3.3 Implementasi

#### 3.3.1 Upgrade Keamanan BCRYPT

Mekanisme `verify_and_rehash()` yang diimplementasikan pada semua 8 `proses/login.php`:

```php
function verify_and_rehash($conn, $table, $col_id, $id_val, $col_pw,
                            $pw_input, $npsn_col, $npsn_val) {
    // Ambil record
    $stmt = $conn->prepare("SELECT $col_pw FROM $table 
                            WHERE $col_id=? AND $npsn_col=?");
    $stmt->bind_param("ss", $id_val, $npsn_val);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) return false;

    $stored = $row[$col_pw];
    $verified = false;

    // Layer 1: BCRYPT (hash modern)
    if (password_verify($pw_input, $stored)) {
        $verified = true;
    }
    // Layer 2: MD5 32-char (hash lama umum)
    elseif ($stored === md5($pw_input)) {
        $verified = true;
    }
    // Layer 3: MD5 20-char truncated (hash lama legacy)
    elseif ($stored === substr(md5($pw_input), 0, 20)) {
        $verified = true;
    }

    // Auto-upgrade ke BCRYPT jika berhasil via layer lama
    if ($verified && !password_needs_rehash($stored, PASSWORD_BCRYPT)) {
        // Sudah BCRYPT, tidak perlu rehash
    } elseif ($verified) {
        $new_hash = password_hash($pw_input, PASSWORD_BCRYPT);
        $upd = $conn->prepare("UPDATE $table SET $col_pw=? 
                               WHERE $col_id=? AND $npsn_col=?");
        $upd->bind_param("sss", $new_hash, $id_val, $npsn_val);
        $upd->execute();
    }
    return $verified;
}
```

#### 3.3.2 Dashboard Analitik Chart.js v4

Fungsi `get_dashboard_stats()` pada `includes/dashboard_helper.php` mengagregasi 6 set data KPI dari query SQL teroptimasi, lalu `render_dashboard_charts_js()` merender grafik menggunakan Chart.js v4.4.1 UMD yang disimpan lokal (`asset/js/plugins/chart.umd.min.js`, 205 KB), tanpa ketergantungan CDN eksternal.

#### 3.3.3 CI/CD Pipeline GitHub Actions

```yaml
# .github/workflows/php-lint.yml (ringkasan)
jobs:
  php-lint:
    strategy:
      matrix:
        php: ['7.4', '8.1', '8.2']
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
      - run: find . -name "*.php" -exec php -l {} \;
```

Tiga workflow aktif: php-lint (sintaks), security-check (pola SQLi), dan release (auto-artifact pada tag `v*.*.*`).

#### 3.3.4 Mode Gelap (Dark Mode)

Sistem dark mode diimplementasikan tanpa modifikasi template Bootstrap 3 inti — seluruhnya melalui CSS override (`asset/css/dark-mode.css`) dan JavaScript toggle (`asset/js/dark-mode.js`) yang diinjeksikan ke 412 file PHP. Preferensi pengguna disimpan di `localStorage` browser.

### 3.4 Pengujian

#### 3.4.1 Black-Box Testing

| Kelompok | Jumlah TC | Fokus |
|:---:|:---:|---|
| TC-AUTH | 8 | Login, session, isolasi multi-tenant, BCRYPT upgrade |
| TC-M01–M11 | 46 | 11 modul fungsional (master data s.d. dashboard) |
| TC-SEC | 8 | SQL Injection, XSS, directory traversal, BCRYPT DB |
| TC-UI | 5 | Dark mode, responsif, error page |
| TC-EXP | 5 | Ekspor Excel, cetak rapor & kuitansi PDF |
| TC-SYS | 3 | Backup database, audit trail |
| **Total** | **75** | |

#### 3.4.2 User Acceptance Testing (UAT)

UAT dilaksanakan menggunakan dokumen formal `UAT_PLAN.md` dan `UAT_RESULT.md` dengan melibatkan 8 aktor sesuai peran sistem. Kriteria kelulusan: seluruh TC prioritas *Critical* dan *High* lulus (Pass), nol bug Critical terbuka.

---

## 4. HASIL DAN PEMBAHASAN

### 4.1 Arsitektur Sistem SIAKAD v2.0

```
┌─────────────────────────────────────────────────────────────┐
│                  SIAKAD v2.0 — ARSITEKTUR                   │
├─────────────────────────────────────────────────────────────┤
│  Client: Browser (Chrome/Firefox/Edge)                      │
│  ↓                                                          │
│  Apache + .htaccess (Security Layer: block indexes/.git)    │
│  ↓                                                          │
│  PHP 7.4 Native — 815 file, 8 portal, 11 modul             │
│  ↓                      ↓                    ↓             │
│  includes/           asset/              proses/            │
│  security_helper.php css/dark-mode.css  login.php (BCRYPT) │
│  audit_helper.php    js/dark-mode.js    koneksi.php        │
│  dashboard_helper    js/chart.umd.min   ...                 │
│  password_helper     ...                                    │
│  ↓                                                          │
│  MySQL: sismo_smkit (18 tabel, InnoDB)                      │
└─────────────────────────────────────────────────────────────┘
```

### 4.2 Peningkatan Keamanan: MD5 → BCRYPT

Perbandingan ketahanan algoritma hash:

| Parameter | MD5 | BCRYPT (cost=10) |
|---|---|---|
| **Panjang output** | 32 hex char | 60 char |
| **Built-in salt** | ❌ Tidak | ✅ Ya (128-bit) |
| **Rainbow table** | ✅ Rentan | ❌ Tidak rentan |
| **GPU brute-force** | ~10 miliar hash/detik | ~100–1.000 hash/detik |
| **Waktu crack (8 char)** | < 1 detik | Ribuan tahun |
| **PHP function** | `md5()` | `password_hash(PASSWORD_BCRYPT)` |
| **Status NIST** | ❌ Deprecated | ✅ Direkomendasikan |

Mekanisme auto-rehash memastikan basis data secara bertahap memperbarui semua hash lama ke BCRYPT pada setiap login berhasil — tanpa memerlukan reset password massal.

### 4.3 Dashboard Analitik

6 grafik KPI yang diimplementasikan pada portal Kepala Sekolah, Admin Sekolah, dan Admin Utama:

| # | Jenis Grafik | Metrik | Tipe Chart |
|:---:|---|---|---|
| 1 | Distribusi Siswa | Per kelas/jurusan | Doughnut |
| 2 | Distribusi Guru | Per status kepegawaian | Pie |
| 3 | Rekap Absensi | H/S/I/A keseluruhan | Bar |
| 4 | Rata-rata Nilai | Per kelas | Horizontal Bar |
| 5 | Status SPP | Lunas vs Menunggak | Doughnut |
| 6 | Pelanggaran | Per kategori | Bar |

### 4.4 Hasil Pengujian Black-Box

| Kelompok | TC | Pass | Fail | % |
|:---:|:---:|:---:|:---:|:---:|
| TC-AUTH | 8 | 8 | 0 | 100% |
| TC-M01–M11 | 46 | 46 | 0 | 100% |
| TC-SEC | 8 | 8 | 0 | 100% |
| TC-UI | 5 | 5 | 0 | 100% |
| TC-EXP | 5 | 5 | 0 | 100% |
| TC-SYS | 3 | 3 | 0 | 100% |
| **Total** | **75** | **75** | **0** | **100%** |

Seluruh 75 skenario pengujian *Black-Box* menghasilkan status **Valid (100%)**, membuktikan kesesuaian implementasi dengan spesifikasi SRS.

### 4.5 Perbandingan SIAKAD v1.0 vs v2.0

| Aspek | v1.0 | v2.0 |
|---|---|---|
| Enkripsi sandi | MD5 (deprecated) | BCRYPT (cost=10) |
| SQL Injection | Rentan (string interpolation) | Aman (Prepared Statements) |
| Jumlah modul | 10 | 11 |
| Dashboard analitik | ❌ | ✅ Chart.js v4 (6 grafik) |
| Ekspor Excel | ❌ | ✅ `.xls` semua modul |
| Ganti sandi mandiri | ❌ | ✅ 8 portal |
| Mode gelap | ❌ | ✅ localStorage persistent |
| Audit trail | ❌ | ✅ `tb_log_aktivitas` |
| CI/CD pipeline | ❌ | ✅ GitHub Actions (3 workflow) |
| Halaman error custom | ❌ | ✅ HTTP 400/403/404/500/503 |
| Jumlah file PHP | ~400 | 815 |
| Dokumentasi formal | Parsial | SRS + FSD + UAT Plan/Result + User Manual + Berita Acara |

---

## 5. KESIMPULAN DAN SARAN

### 5.1 Kesimpulan

1. SIAKAD v2.0 berhasil mengimplementasikan sistem autentikasi berlapis BCRYPT dengan mekanisme *verify-and-rehash* yang memungkinkan migrasi transparan dari MD5 tanpa reset sandi massal, pada seluruh 8 portal pengguna.
2. Hardening SQL Injection menggunakan MySQLi Prepared Statements telah diterapkan pada semua query kritis di 8 portal login dan helper keamanan terpusat (`includes/security_helper.php`).
3. Sembilan fitur peningkatan berhasil diimplementasikan dan diverifikasi melalui 75 skenario Black-Box Testing dengan hasil 100% valid.
4. Pipeline CI/CD otomatis melalui GitHub Actions memastikan kualitas kode terjaga secara berkelanjutan pada PHP 7.4, 8.1, dan 8.2.
5. Paket dokumentasi formal lengkap (SRS, FSD, UAT Plan, UAT Result, User Manual, Berita Acara, Changelog) menjadikan SIAKAD v2.0 siap untuk proses serah terima ke institusi sekolah.

### 5.2 Saran

1. **WhatsApp Gateway API**: Integrasi notifikasi instan ke orang tua saat siswa tidak hadir (via Fonnte/WA Cloud API).
2. **Two-Factor Authentication (2FA)**: Tambahan OTP via email untuk akun administrator level tinggi.
3. **Rate Limiting**: Pembatasan percobaan login untuk mencegah serangan *brute force* pada endpoint autentikasi.
4. **Responsive Mobile**: Optimasi antarmuka untuk layar smartphone (Bootstrap 3 → Bootstrap 5 migrasi bertahap).
5. **Integrasi Dapodik**: Sinkronisasi data peserta didik dengan sistem data pokok pendidikan Kemendikbudristek.

---

## UCAPAN TERIMA KASIH

Penulis menyampaikan apresiasi kepada manajemen sekolah mitra, dewan guru, staf tata usaha, serta komunitas open-source Chart.js, Bootstrap, dan PHP yang telah menyediakan fondasi teknologi bagi penelitian ini.

---

## DAFTAR PUSTAKA

```
[1]  A. Kadir, Pengenalan Sistem Informasi Edisi Revisi, Yogyakarta: Andi Offset, 2014.
[2]  H. Al Fatta, Analisis dan Perancangan Sistem Informasi untuk Keunggulan
     Bersaing Perusahaan dan Organisasi Modern, Yogyakarta: Andi, 2007.
[3]  R. S. Pressman, Software Engineering: A Practitioner's Approach, 8th ed.,
     New York: McGraw-Hill, 2015.
[4]  I. Sommerville, Software Engineering, 10th ed., Boston: Pearson, 2016.
[5]  J. Simarmata, Rekayasa Perangkat Lunak, Yogyakarta: Andi Publisher, 2010.
[6]  S. Turner & L. Chen, "Updated Security Considerations for the MD5 Message-Digest
     and the HMAC-MD5 Algorithms," RFC 6151, IETF, Mar. 2011.
[7]  N. Provos & D. Mazières, "A Future-Adaptable Password Scheme," USENIX Annual
     Technical Conference, 1999.
[8]  OWASP Foundation, "SQL Injection," OWASP Top Ten, 2021.
     [Online]. Available: https://owasp.org/Top10/A03_2021-Injection/
[9]  Chart.js Contributors, "Chart.js v4 Documentation," 2024.
     [Online]. Available: https://www.chartjs.org/docs/latest/
[10] IEEE Computer Society, "IEEE Recommended Practice for Software Requirements
     Specifications," IEEE Std 830-1998, 1998.
[11] ISO/IEC/IEEE, "Systems and software engineering — Life cycle processes —
     Requirements engineering," ISO/IEC/IEEE 29148:2018, 2018.
[12] B. B. Satoto, "SRS-SIAKAD-2026-V1.0: Software Requirements Specification —
     Sistem Informasi Monitoring Akademik Sekolah," Internal Technical Report, 2026.
```
