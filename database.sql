-- Membuat database dengan dukungan karakter Unicode.
CREATE DATABASE IF NOT EXISTS db_akademik
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Memilih database yang digunakan oleh aplikasi.
USE db_akademik;

-- Membuat tabel utama untuk menyimpan informasi mata kuliah.
CREATE TABLE IF NOT EXISTS mata_kuliah (
    IdMataKuliah INT AUTO_INCREMENT PRIMARY KEY,
    KodeMataKuliah VARCHAR(20) NOT NULL UNIQUE,
    NamaMataKuliah VARCHAR(100) NOT NULL UNIQUE,
    ProgramStudi VARCHAR(50) NOT NULL,
    Semester INT NOT NULL,
    SKS INT NOT NULL,
    Status ENUM('Aktif', 'Tidak Aktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Mengisi beberapa contoh data tanpa menggandakan data yang sudah ada.
INSERT INTO mata_kuliah
    (KodeMataKuliah, NamaMataKuliah, ProgramStudi, Semester, SKS, Status)
VALUES
    ('SKA-0309', 'Pemrograman Web Dasar', 'D3 Komputerisasi Akuntansi', 3, 3, 'Aktif'),
    ('SKA-0308', 'Akuntansi Keuangan Menengah', 'D3 Komputerisasi Akuntansi', 3, 3, 'Aktif'),
    ('SSI-0310', 'Basis Data Relasional', 'S1 Sistem Informasi', 3, 3, 'Aktif'),
    ('SKP-0102', 'Pengantar Aplikasi Komputer', 'D3 Komputerisasi Akuntansi', 1, 2, 'Tidak Aktif')
ON DUPLICATE KEY UPDATE
    NamaMataKuliah = VALUES(NamaMataKuliah);
