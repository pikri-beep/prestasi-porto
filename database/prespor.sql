-- PresPor Database Schema (prespor.db / MySQL)
-- Struktur tabel yang dipetakan secara presisi dengan form atribut HTML & Prototipe Frontend

CREATE DATABASE IF NOT EXISTS `prespor` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `prespor`;

-- 1. Tabel users (Identitas Siswa & Admin)
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` INT AUTO_INCREMENT PRIMARY KEY,
  `nisn` VARCHAR(10) NOT NULL UNIQUE,
  `nama` VARCHAR(100) NOT NULL,
  `kelas` VARCHAR(25) NOT NULL,
  `alamat` TEXT NOT NULL,
  `gmail` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'siswa') DEFAULT 'siswa',
  `pas_foto` VARCHAR(255) DEFAULT 'default_avatar.jpg',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel prestasi (Rekam Jejak Capaian Prestasi Siswa)
CREATE TABLE IF NOT EXISTS `prestasi` (
  `id_prestasi` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `nisn` VARCHAR(10) NOT NULL,
  `prestasi` TEXT NOT NULL,
  `bidang` ENUM('Teknologi', 'Seni', 'Olahraga', 'Akademik', 'Non-Akademik') NOT NULL,
  `tingkat` ENUM('Sekolah', 'Kota/Kabupaten', 'Provinsi', 'Nasional', 'Internasional') NOT NULL,
  `tahun` YEAR NOT NULL,
  `bukti_prestasi` VARCHAR(255) NOT NULL,
  `status` ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending',
  `catatan` TEXT NULL,
  `tgl_pengajuan` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Tabel portofolio (Karya & Inovasi Kejuruan Siswa)
CREATE TABLE IF NOT EXISTS `portofolio` (
  `id_portofolio` INT AUTO_INCREMENT PRIMARY KEY,
  `id_user` INT NOT NULL,
  `nisn` VARCHAR(10) NOT NULL,
  `portofolio` TEXT NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `tipe_bukti` ENUM('link', 'gambar', 'teks') NOT NULL,
  `bukti_portofolio` TEXT NOT NULL,
  `status` ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending',
  `catatan` TEXT NULL,
  `tgl_pengajuan` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Tabel berita (Pengumuman & Quick News Humas)
CREATE TABLE IF NOT EXISTS `berita` (
  `id_berita` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `thumbnail` VARCHAR(255) NOT NULL,
  `isi` TEXT NOT NULL,
  `created_at` DATE NOT NULL
) ENGINE=InnoDB;

-- Data Dummy Awal
INSERT INTO `users` (`id_user`, `nisn`, `nama`, `kelas`, `alamat`, `gmail`, `password`, `role`, `pas_foto`) VALUES
(1, '0065432101', 'Ahmad Faiz Pratama', 'XII PPLG 1', 'Jl. Merdeka No. 45, Kota Bandung', 'ahmad.faiz@smkn1.sch.id', '$2y$10$abcdefghijklmnopqrstuv', 'siswa', 'faiz.jpg'),
(2, '0065432102', 'Siti Nurhaliza Putri', 'XII DKV 2', 'Jl. Surya Kencana No. 12, Bandung', 'siti.nurhaliza@smkn1.sch.id', '$2y$10$abcdefghijklmnopqrstuv', 'siswa', 'siti.jpg'),
(3, '0065432103', 'Budi Santoso', 'XI TJKT 1', 'Jl. Anggrek No. 8, Cimahi', 'budi.santoso@smkn1.sch.id', '$2y$10$abcdefghijklmnopqrstuv', 'siswa', 'budi.jpg'),
(4, '1987051201', 'Drs. Bambang Haryadi, M.Kom', 'Guru Pembina', 'Kompleks Guru SMKN 1 No. 3', 'admin.kurasi@smkn1.sch.id', '$2y$10$abcdefghijklmnopqrstuv', 'admin', 'bambang.jpg')
ON DUPLICATE KEY UPDATE `nisn`=`nisn`;

