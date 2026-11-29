-- ==============================================================================
-- SKRIP MIGRASI: PENAMBAHAN TABEL LOG AKTIVITAS (AUDIT TRAIL)
-- Sistem Informasi Monitoring Akademik Sekolah (SIAKAD)
-- Penulis: Bagus Budi Satoto (Web Developer) | Email: bagusbudi1308@gmail.com
-- ==============================================================================

CREATE TABLE IF NOT EXISTS `tb_log_aktivitas` (
  `id_log` INT(11) NOT NULL AUTO_INCREMENT,
  `npsn` INT(10) NULL DEFAULT NULL COMMENT 'NPSN sekolah terkait (NULL untuk Admin Utama)',
  `user_id` VARCHAR(50) NOT NULL COMMENT 'NIPD / Kode Guru / NPSN / Nama Admin',
  `nama_user` VARCHAR(100) NOT NULL COMMENT 'Nama lengkap pengguna',
  `role` VARCHAR(50) NOT NULL COMMENT 'Peran pengguna saat beraktivitas',
  `aksi` VARCHAR(50) NOT NULL COMMENT 'Jenis aksi: LOGIN, LOGIN_GAGAL, TAMBAH, EDIT, HAPUS, CETAK, BACKUP',
  `modul` VARCHAR(100) NOT NULL COMMENT 'Modul yang diakses/diubah',
  `keterangan` TEXT NULL COMMENT 'Rincian deskripsi aktivitas',
  `ip_address` VARCHAR(45) NULL DEFAULT NULL COMMENT 'Alamat IP klien',
  `user_agent` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Informasi browser/perangkat',
  `waktu` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Stempel waktu aktivitas',
  PRIMARY KEY (`id_log`),
  INDEX `idx_log_npsn` (`npsn`),
  INDEX `idx_log_aksi` (`aksi`),
  INDEX `idx_log_waktu` (`waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Tabel rekam jejak aktivitas dan audit keamanan sistem SIAKAD';
