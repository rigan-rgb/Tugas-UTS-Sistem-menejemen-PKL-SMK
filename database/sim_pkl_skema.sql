-- Skema referensi MySQL (untuk ERD/dokumentasi).
-- Cara resmi membuat tabel tetap lewat: php artisan migrate
CREATE DATABASE IF NOT EXISTS sim_pkl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sim_pkl;

-- Kolom tambahan pada tabel users (bawaan Laravel)
-- ALTER TABLE users ADD role ENUM('admin','guru','siswa') NOT NULL DEFAULT 'siswa';

CREATE TABLE siswa (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  nis VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(255) NOT NULL,
  kelas VARCHAR(20) NOT NULL,
  jurusan VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE dudi (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(255) NOT NULL,
  alamat TEXT NOT NULL,
  kontak VARCHAR(30) NOT NULL,
  kuota SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
);
CREATE TABLE penempatan (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  siswa_id BIGINT UNSIGNED NOT NULL,
  dudi_id BIGINT UNSIGNED NOT NULL,
  guru_id BIGINT UNSIGNED NULL,
  tgl_mulai DATE NOT NULL,
  tgl_selesai DATE NOT NULL,
  status ENUM('berjalan','selesai') NOT NULL DEFAULT 'berjalan',
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  FOREIGN KEY (dudi_id) REFERENCES dudi(id) ON DELETE CASCADE,
  FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE jurnal (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  penempatan_id BIGINT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  kegiatan TEXT NOT NULL,
  berkas_path VARCHAR(255) NULL,
  berkas_nama VARCHAR(255) NULL,
  diverifikasi TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (penempatan_id) REFERENCES penempatan(id) ON DELETE CASCADE
);

-- Fitur pengajuan PKL
ALTER TABLE dudi ADD COLUMN direkomendasikan TINYINT(1) NOT NULL DEFAULT 0 AFTER kuota;

CREATE TABLE pengajuan (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  siswa_id BIGINT UNSIGNED NOT NULL,
  dudi_id BIGINT UNSIGNED NULL,
  nama_usulan VARCHAR(150) NULL,
  alamat_usulan TEXT NULL,
  kontak_usulan VARCHAR(30) NULL,
  alasan TEXT NOT NULL,
  status ENUM('menunggu','disetujui','ditolak','dibatalkan') NOT NULL DEFAULT 'menunggu',
  catatan_admin TEXT NULL,
  diproses_oleh BIGINT UNSIGNED NULL,
  diproses_pada TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  FOREIGN KEY (dudi_id) REFERENCES dudi(id) ON DELETE SET NULL,
  FOREIGN KEY (diproses_oleh) REFERENCES users(id) ON DELETE SET NULL
);
