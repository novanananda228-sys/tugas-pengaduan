CREATE DATABASE IF NOT EXISTS db_surat_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_surat_sekolah;

CREATE TABLE siswa (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nis VARCHAR(30) NOT NULL UNIQUE,
 nisn VARCHAR(20) NULL,
 nama VARCHAR(100) NOT NULL,
 jenis_kelamin ENUM('L','P') NULL,
 tempat_lahir VARCHAR(100) NULL,
 tanggal_lahir DATE NULL,
 kelas VARCHAR(30) NULL,
 jurusan VARCHAR(100) NULL,
 alamat TEXT NULL,
 no_hp VARCHAR(20) NULL,
 status ENUM('aktif','lulus','pindah') NOT NULL DEFAULT 'aktif',
 INDEX idx_siswa_kelas(kelas)
) ENGINE=InnoDB;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 nis VARCHAR(30) NULL UNIQUE,
 kelas VARCHAR(30) NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('siswa','tu','pejabat') NOT NULL DEFAULT 'siswa',
 siswa_id INT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_users_siswa FOREIGN KEY(siswa_id) REFERENCES siswa(id)
) ENGINE=InnoDB;

CREATE TABLE jenis_surat (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_surat VARCHAR(120) NOT NULL,
 kode_surat VARCHAR(20) NOT NULL UNIQUE,
 deskripsi TEXT NULL,
 status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE pengajuan_surat (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kode_registrasi VARCHAR(30) NOT NULL UNIQUE,
 user_id INT NOT NULL,
 jenis_surat_id INT NOT NULL,
 keperluan TEXT NOT NULL,
 lampiran VARCHAR(255) NULL,
 status ENUM('menunggu_verifikasi_tu','perlu_perbaikan','menunggu_persetujuan','disetujui','ditolak','selesai') NOT NULL DEFAULT 'menunggu_verifikasi_tu',
 catatan_admin TEXT NULL,
 catatan_pejabat TEXT NULL,
 tanggal_pengajuan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NULL,
 CONSTRAINT fk_pengajuan_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_pengajuan_jenis FOREIGN KEY(jenis_surat_id) REFERENCES jenis_surat(id),
 INDEX idx_status(status), INDEX idx_tanggal(tanggal_pengajuan)
) ENGINE=InnoDB;

CREATE TABLE nomor_surat (
 id INT AUTO_INCREMENT PRIMARY KEY,
 tahun YEAR NOT NULL,
 nomor_urut INT NOT NULL,
 nomor_lengkap VARCHAR(100) NOT NULL UNIQUE,
 pengajuan_id INT NOT NULL UNIQUE,
 tanggal_terbit DATE NOT NULL,
 CONSTRAINT fk_nomor_pengajuan FOREIGN KEY(pengajuan_id) REFERENCES pengajuan_surat(id),
 UNIQUE KEY uq_tahun_urut(tahun,nomor_urut)
) ENGINE=InnoDB;

CREATE TABLE riwayat_pengajuan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 pengajuan_id INT NOT NULL,
 user_id INT NOT NULL,
 status_sebelumnya VARCHAR(40) NULL,
 status_baru VARCHAR(40) NOT NULL,
 catatan TEXT NULL,
 waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_riwayat_pengajuan FOREIGN KEY(pengajuan_id) REFERENCES pengajuan_surat(id),
 CONSTRAINT fk_riwayat_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_riwayat_pengajuan(pengajuan_id)
) ENGINE=InnoDB;

INSERT INTO jenis_surat(nama_surat,kode_surat,deskripsi) VALUES
('Surat Keterangan Kelakuan Baik','SKKB','Keterangan perilaku baik siswa.'),
('Surat Izin Kegiatan','SIK','Surat untuk keperluan izin kegiatan.'),
('Surat Pengantar Magang / PKL','SPKL','Surat pengantar praktik kerja lapangan.'),
('Surat Keterangan Aktif Siswa','SKAS','Keterangan bahwa siswa masih aktif.');
