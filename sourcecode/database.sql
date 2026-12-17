-- ============================================================
-- Database untuk aplikasi CRUD Mahasiswa (PHP Native + MySQLi)
-- Cara pakai: buka phpMyAdmin (http://localhost/phpmyadmin),
-- pilih tab "Import", lalu pilih file ini.
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_mahasiswa
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_mahasiswa;

CREATE TABLE IF NOT EXISTS mahasiswa (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nrp        CHAR(10)     NOT NULL,
  nama       VARCHAR(100) NOT NULL,
  jurusan    VARCHAR(50)  NOT NULL,
  email      VARCHAR(100) NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_mahasiswa_nrp (nrp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh (INSERT IGNORE agar aman jika file diimport lebih dari sekali)
INSERT IGNORE INTO mahasiswa (nrp, nama, jurusan, email) VALUES
  ('5025251101', 'Ahmad Rizki Pratama', 'Teknik Informatika', 'ahmad@student.its.ac.id'),
  ('5025251102', 'Aisyah Nur Fadilah',  'Sistem Informasi',   'aisyah@student.its.ac.id'),
  ('5025251103', 'Budi Santoso',        'Teknik Komputer',    'budi@student.its.ac.id'),
  ('5025251104', 'Dewi Lestari',        'Statistika',         'dewi@student.its.ac.id'),
  ('5025251105', 'Reza Fahlevi',        'Teknik Elektro',     'reza@student.its.ac.id');
