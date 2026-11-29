# PANDUAN PENGGUNA (USER MANUAL)
## Sistem Informasi Monitoring Akademik Sekolah (SIAKAD / SISMO)

---

### Informasi Dokumen

| Atribut | Keterangan |
|---|---|
| **Nama Sistem** | Sistem Informasi Monitoring Akademik Sekolah (SIAKAD) |
| **Versi Dokumen** | 1.0 |
| **Penyusun** | **Bagus Budi Satoto** — Web Developer |
| **Tanggal** | 29 November 2026 |
| **Versi Sistem** | v2.0.0 |

---

## Daftar Isi
1. [Pendahuluan & Cara Akses](#1-pendahuluan--cara-akses)
2. [Panduan Admin Utama](#2-panduan-admin-utama)
3. [Panduan Admin Sekolah](#3-panduan-admin-sekolah)
4. [Panduan Kepala Sekolah](#4-panduan-kepala-sekolah)
5. [Panduan Wali Kelas / Guru](#5-panduan-wali-kelas--guru)
6. [Panduan Guru BK](#6-panduan-guru-bk)
7. [Panduan Tata Usaha](#7-panduan-tata-usaha)
8. [Panduan Siswa](#8-panduan-siswa)
9. [Panduan Wali Murid](#9-panduan-wali-murid)
10. [Fitur Umum (Semua Pengguna)](#10-fitur-umum-semua-pengguna)

---

## 1. Pendahuluan & Cara Akses

### 1.1 Persyaratan Sistem
- **Browser**: Google Chrome, Mozilla Firefox, atau Microsoft Edge versi terbaru
- **Koneksi**: Terhubung ke jaringan sekolah (LAN/WiFi) atau internet
- **Resolusi Layar**: Minimum 1024×768 (direkomendasikan 1366×768 atau lebih)

### 1.2 Cara Membuka Sistem
1. Buka browser favorit Anda
2. Ketik alamat SIAKAD di kolom URL:
   - Jaringan Lokal: `http://[IP-Server]/siakad/`
   - Online: `http://siakad.sekolah.sch.id/`
3. Halaman login utama akan tampil

### 1.3 Halaman Login Utama

```
┌─────────────────────────────────────┐
│          SIAKAD — Login             │
│                                     │
│  ID / NPSN : [________________]     │
│  Password  : [________________]     │
│                                     │
│           [  MASUK  ]               │
└─────────────────────────────────────┘
```

**Cara Login:**
1. Masukkan ID/NPSN sesuai peran Anda
2. Masukkan Password
3. Klik tombol **MASUK**
4. Jika berhasil, Anda akan diarahkan ke dashboard portal Anda

> **⚠️ Penting**: Jangan bagikan password kepada siapapun. Sistem mencatat semua aktivitas login.

### 1.4 Mode Gelap (Dark Mode)
- Klik ikon 🌙 di pojok kanan navbar untuk mengaktifkan tema gelap
- Klik lagi untuk kembali ke tema terang ☀️
- Preferensi tersimpan otomatis, tidak perlu diulang setiap login

---

## 2. Panduan Admin Utama

**Login dengan**: Username dan Password Admin Utama (dari tabel `tb_admin`)

### 2.1 Dashboard Admin Utama
- Menampilkan statistik global: jumlah sekolah terdaftar, total pengguna aktif
- Grafik aktivitas sistem

### 2.2 Manajemen Akun Sekolah
1. Klik menu **Data Sekolah** di sidebar
2. Untuk **menambah sekolah baru**: Klik tombol ➕ **Tambah** → isi form → **Simpan**
3. Untuk **mengedit**: Klik ✏️ pada baris sekolah
4. Untuk **menghapus**: Klik 🗑️ → konfirmasi

### 2.3 Backup Database
1. Klik menu **Backup Database** di sidebar
2. Klik tombol **💾 Unduh Backup**
3. File SQL akan terunduh otomatis ke komputer Anda
4. Simpan file backup di tempat yang aman

> **Rekomendasi**: Lakukan backup minimal 1x seminggu, atau sebelum perubahan data besar.

### 2.4 Log Aktivitas Sistem
1. Klik menu **Log Aktivitas**
2. Lihat semua aktivitas pengguna: login, tambah data, edit, hapus
3. Filter berdasarkan tanggal atau pengguna

### 2.5 Ganti Password Admin Utama
1. Klik nama akun di pojok kanan atas → **Ganti Password**
2. Isi: Password Lama → Password Baru → Konfirmasi Password Baru
3. Klik **Simpan**

---

## 3. Panduan Admin Sekolah

**Login dengan**: NPSN sekolah dan Password Sekolah

### 3.1 Dashboard
Menampilkan ringkasan data sekolah: jumlah siswa, guru, kelas, dan 6 grafik statistik.

### 3.2 Manajemen Data Guru & Karyawan
**Tambah Guru Baru:**
1. Sidebar → **Data Guru** → Klik ➕ **Tambah Guru**
2. Isi form: Kode Guru, NIP, Nama Lengkap, Status Kepegawaian, Mata Pelajaran
3. Klik **Simpan**

**Edit Data Guru:**
1. Klik ✏️ pada baris guru yang ingin diedit
2. Ubah data yang perlu diperbarui
3. Klik **Update**

### 3.3 Manajemen Data Siswa
**Tambah Siswa Baru:**
1. Sidebar → **Data Siswa** → Klik ➕ **Tambah Siswa**
2. Isi: NIPD, NISN, Nama Lengkap, TTL, Jenis Kelamin, Alamat, Kelas, Jurusan
3. Isi data orang tua/wali murid
4. Klik **Simpan**

**Export Data Siswa ke Excel:**
1. Di halaman Data Siswa, klik tombol **📊 Ekspor Excel**
2. File .xls akan terunduh otomatis

### 3.4 Manajemen Nilai
1. Sidebar → **Nilai Siswa**
2. Pilih Kelas dan Mata Pelajaran
3. Input nilai: Tugas, UTS, UAS untuk setiap siswa
4. Klik **Simpan**

### 3.5 Cetak Rapor
1. Sidebar → **Rapor** → Pilih siswa atau cetak per kelas
2. Klik **🖨️ Cetak Rapor**
3. Dialog print browser akan muncul → pilih **Save as PDF** atau printer

### 3.6 Jadwal Pelajaran
1. Sidebar → **Jadwal KBM**
2. Tambah jadwal: pilih Kelas, Mapel, Guru, Hari, Jam Mulai–Selesai
3. Klik **Simpan**

---

## 4. Panduan Kepala Sekolah

**Login dengan**: Kode Guru (status: Kepala Sekolah) dan Password

### 4.1 Dashboard Eksekutif
Dashboard menampilkan **6 grafik statistik** sekolah:
- 📊 Distribusi Siswa per Kelas
- 👩‍🏫 Distribusi Guru per Status
- 📅 Rekapitulasi Absensi (H/S/I/A)
- 📝 Rata-rata Nilai per Kelas
- 💰 Statistik Pembayaran SPP
- ⚠️ Pelanggaran Siswa per Kategori

### 4.2 Melihat Laporan
1. Sidebar → **Laporan** (Absensi / Nilai / Keuangan / Pelanggaran)
2. Filter periode (bulan/semester/tahun ajaran)
3. Data tersaji dalam tabel yang dapat dicetak

### 4.3 Melihat Data Guru & Siswa (Read-Only)
Kepala Sekolah dapat melihat seluruh data guru dan siswa namun **tidak dapat mengubah** data.

---

## 5. Panduan Wali Kelas / Guru

**Login dengan**: Kode Guru dan Password

### 5.1 Input Absensi Siswa
1. Sidebar → **Absensi** → **Input Absensi**
2. Pilih **Kelas** dan **Tanggal**
3. Untuk setiap siswa, pilih status:
   - **H** = Hadir
   - **S** = Sakit (sertakan keterangan)
   - **I** = Izin (sertakan keterangan)
   - **A** = Alpa (tidak ada keterangan)
4. Klik **Simpan Absensi**

> **Catatan**: Absensi hanya bisa diinput untuk tanggal yang belum ada datanya.

### 5.2 Input Nilai Siswa
1. Sidebar → **Nilai** → **Input Nilai**
2. Pilih Kelas dan Mata Pelajaran yang Anda ampu
3. Isi kolom:
   - **Nilai Tugas** (0–100)
   - **Nilai UTS** (0–100)
   - **Nilai UAS** (0–100)
   - **Predikat/Bobot** (otomatis atau manual)
4. Klik **Simpan Nilai**

### 5.3 Melihat Rekap Absensi
1. Sidebar → **Absensi** → **Rekap Absensi**
2. Pilih kelas dan periode (bulan/semester)
3. Tabel rekap H/S/I/A per siswa akan tampil

### 5.4 Pesan Internal
1. Sidebar → **Pesan** → **Tulis Pesan**
2. Pilih penerima (sesama guru, wali murid, siswa)
3. Isi subjek dan isi pesan
4. Klik **Kirim**

---

## 6. Panduan Guru BK

**Login dengan**: Kode Guru (status: BK) dan Password

### 6.1 Input Catatan Pelanggaran
1. Sidebar → **Pelanggaran** → ➕ **Tambah Pelanggaran**
2. Pilih Siswa (berdasarkan nama/NIPD)
3. Isi: Tanggal, Kategori Pelanggaran, Poin Sanksi, Keterangan
4. Klik **Simpan**

### 6.2 Input Catatan Konseling
1. Sidebar → **Konseling** → ➕ **Tambah Konseling**
2. Pilih Siswa
3. Isi: Tanggal Konseling, Masalah, Solusi/Hasil Pembinaan
4. Klik **Simpan**

### 6.3 Melihat Rekap Poin Pelanggaran Siswa
1. Sidebar → **Rekap Pelanggaran**
2. Cari siswa berdasarkan nama atau kelas
3. Lihat total poin dan riwayat detail

> **Ketentuan**: Siswa dengan poin ≥ 100 otomatis mendapat tanda peringatan di dashboard.

---

## 7. Panduan Tata Usaha

**Login dengan**: Kode Guru (status: TU) dan Password

### 7.1 Membuat Tagihan SPP
1. Sidebar → **Tagihan** → ➕ **Buat Tagihan**
2. Pilih: Jenis Tagihan, Nominal, Jatuh Tempo, Target (per siswa/kelas/semua)
3. Klik **Buat Tagihan**

### 7.2 Input Pembayaran
1. Sidebar → **Pembayaran** → ➕ **Input Pembayaran**
2. Cari tagihan siswa berdasarkan nama/NIPD
3. Isi: Tanggal Bayar, Nominal yang Dibayarkan
4. Klik **Simpan Pembayaran**

### 7.3 Cetak Kuitansi
1. Di halaman daftar pembayaran, klik 🖨️ **Cetak Kuitansi** pada baris pembayaran
2. Halaman cetak A5 landscape akan terbuka
3. Gunakan **Ctrl+P** → pilih printer atau **Save as PDF**

### 7.4 Ekspor Rekap Keuangan Excel
1. Sidebar → **Laporan Keuangan** → klik **📊 Ekspor Excel**
2. File rekap pembayaran (.xls) terunduh otomatis

---

## 8. Panduan Siswa

**Login dengan**: NIPD (Nomor Induk Peserta Didik) dan Password Siswa

### 8.1 Dashboard Siswa
Menampilkan informasi personal:
- 📋 Profil & biodata diri
- 📅 Jadwal KBM hari ini dan minggu ini
- 📊 Ringkasan nilai semester aktif
- 🗓️ Rekap absensi terakhir
- 💳 Status SPP bulan ini

### 8.2 Melihat Jadwal Pelajaran
1. Sidebar → **Jadwal**
2. Jadwal mingguan lengkap tampil dengan nama guru dan ruangan

### 8.3 Melihat Nilai
1. Sidebar → **Nilai Akademik**
2. Filter berdasarkan semester atau tahun ajaran
3. Nilai per mata pelajaran (Tugas / UTS / UAS / Rata-rata) tampil

### 8.4 Melihat Absensi
1. Sidebar → **Absensi Saya**
2. Rekap H/S/I/A per bulan tampil

### 8.5 Melihat Status SPP
1. Sidebar → **SPP / Keuangan**
2. Status pembayaran per bulan: **Lunas** (hijau) / **Menunggak** (merah)

### 8.6 Ganti Password
1. Klik nama akun di pojok kanan atas → **Ganti Password**
2. Isi: Password Lama → Password Baru (min. 6 karakter) → Konfirmasi
3. Klik **Simpan**

> **Tips Keamanan**: Gunakan kombinasi huruf besar, huruf kecil, dan angka untuk password yang kuat.

---

## 9. Panduan Wali Murid

**Login dengan**: NIPD Anak dan Password Wali Murid (berbeda dari password siswa)

### 9.1 Dashboard Wali Murid
Menampilkan ringkasan perkembangan anak:
- 👦 Profil dan foto anak
- 📅 Kehadiran bulan ini (grafik H/S/I/A)
- 📝 Nilai terkini per mata pelajaran
- ⚠️ Poin pelanggaran (jika ada)
- 💳 Status tagihan SPP

### 9.2 Memantau Kehadiran Anak
1. Sidebar → **Absensi Anak**
2. Filter berdasarkan bulan
3. Lihat rincian hari-hari anak hadir, sakit, izin, atau alpa

### 9.3 Memantau Nilai Anak
1. Sidebar → **Nilai Anak**
2. Pilih semester untuk melihat nilai per mata pelajaran

### 9.4 Memantau Perilaku Anak
1. Sidebar → **Catatan Perilaku** / **Konseling**
2. Lihat riwayat pelanggaran dan catatan bimbingan konseling

### 9.5 Memantau Pembayaran Sekolah
1. Sidebar → **Tagihan & SPP**
2. Status lunas/menunggak per jenis tagihan tampil

### 9.6 Mengirim Pesan ke Guru/Wali Kelas
1. Sidebar → **Pesan** → ✉️ **Tulis Pesan**
2. Pilih penerima (Wali Kelas anak / Guru BK)
3. Isi subjek dan pesan → Kirim

### 9.7 Ganti Password Wali Murid
1. Pojok kanan atas → **Ganti Password**
2. Isi form → **Simpan**

---

## 10. Fitur Umum (Semua Pengguna)

### 10.1 Mode Gelap (Dark Mode)
| Aksi | Cara |
|---|---|
| Aktifkan mode gelap | Klik 🌙 di navbar kanan atas |
| Kembali ke mode terang | Klik ☀️ di navbar kanan atas |
| Preferensi tersimpan | Otomatis, tidak perlu diulang |

### 10.2 Navigasi Sidebar
- Klik ☰ (hamburger) untuk menyembunyikan/menampilkan sidebar
- Di mobile, sidebar otomatis tersembunyi

### 10.3 Pesan Internal
Semua pengguna dapat saling berkirim pesan melalui **Menu Pesan** di sidebar.

### 10.4 Ganti Password Mandiri
Semua pengguna dapat mengganti password sendiri melalui:
- Klik nama akun di navbar kanan atas
- Pilih **Ganti Password**
- Isi form dan simpan

### 10.5 Keluar (Logout)
1. Klik nama akun di pojok kanan atas
2. Pilih **Logout** / **Keluar**
3. Anda akan kembali ke halaman login

> **⚠️ Penting**: Selalu logout setelah selesai menggunakan sistem, terutama di komputer bersama.

### 10.6 Halaman Error
Jika Anda mengakses halaman yang tidak ada atau tidak memiliki izin:
- Halaman **404** tampil dengan tombol "Kembali ke Dashboard"
- Halaman **403** tampil jika Anda tidak memiliki akses ke fitur tersebut

---

## Kontak & Bantuan Teknis

| | |
|---|---|
| **Developer** | Bagus Budi Satoto |
| **Email** | bagusbudi1308@gmail.com |
| **Peran** | Web Developer / Lead Engineer |
| **Versi Sistem** | SIAKAD v2.0.0 |

---

*Dokumen ini diterbitkan sebagai panduan resmi penggunaan Sistem Informasi Monitoring Akademik Sekolah (SIAKAD). Untuk pertanyaan teknis, hubungi tim pengembang.*
