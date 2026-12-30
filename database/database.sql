-- =====================================================
-- Database : catat_servis
-- Aplikasi : Catat Servis (riwayat servis kendaraan)
-- Impor    : mysql -u root -p < database.sql
--            atau phpMyAdmin > Import
-- =====================================================

CREATE DATABASE IF NOT EXISTS catat_servis
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE catat_servis;

DROP TABLE IF EXISTS pengingat;
DROP TABLE IF EXISTS servis;
DROP TABLE IF EXISTS kendaraan;
DROP TABLE IF EXISTS users;

-- Akun pengguna
CREATE TABLE users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,            -- hash dari password_hash()
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kendaraan milik pengguna
CREATE TABLE kendaraan (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  nama       VARCHAR(100) NOT NULL,            -- contoh: Honda Beat 2021
  jenis      ENUM('Sepeda motor','Mobil','Lainnya') NOT NULL DEFAULT 'Sepeda motor',
  plat       VARCHAR(15)  NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_kendaraan_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_kendaraan_user (user_id)
) ENGINE=InnoDB;

-- Catatan servis / perawatan
CREATE TABLE servis (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      INT UNSIGNED NOT NULL,
  kendaraan_id INT UNSIGNED NOT NULL,
  tanggal      DATE         NOT NULL,
  jenis        VARCHAR(80)  NOT NULL,          -- jenis perawatan
  odometer     INT UNSIGNED NOT NULL DEFAULT 0,
  biaya        INT UNSIGNED NOT NULL DEFAULT 0,
  keterangan   VARCHAR(255) NULL,
  bengkel      VARCHAR(100) NULL,
  pekerjaan    TEXT NULL,                      -- yang dikerjakan
  catatan      TEXT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_servis_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_servis_kendaraan FOREIGN KEY (kendaraan_id)
    REFERENCES kendaraan(id) ON DELETE CASCADE,
  INDEX idx_servis_user_tanggal (user_id, tanggal),
  INDEX idx_servis_kendaraan (kendaraan_id)
) ENGINE=InnoDB;

-- Pengingat servis berikutnya
CREATE TABLE pengingat (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  judul      VARCHAR(100) NOT NULL,
  tanggal    DATE         NOT NULL,
  km         INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pengingat_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_pengingat_user_tanggal (user_id, tanggal)
) ENGINE=InnoDB;

-- =====================================================
-- DATA CONTOH
-- Login contoh -> username: mahasiswa | sandi: mahasiswa123
-- =====================================================
INSERT INTO users (id, username, password) VALUES
(1, 'mahasiswa', '$2y$10$qkmbm5QDm2wKDfCZSLzMLuxhW69xt5k4dmPtijFNLjniWn0qrMdHS');

INSERT INTO kendaraan (id, user_id, nama, jenis, plat) VALUES
(1, 1, 'Honda Beat 2021', 'Sepeda motor', 'B 1234 XYZ');

INSERT INTO servis (user_id, kendaraan_id, tanggal, jenis, odometer, biaya, keterangan, bengkel, pekerjaan, catatan) VALUES
(1,1,'2026-09-12','Ganti oli mesin',24380,65000,'Oli mesin diganti dengan oli baru','Bengkel Resmi AHASS','Kuras oli lama, isi oli baru 0,8 L (SAE 10W-30), cek kebocoran mesin','Ganti oli berikutnya sekitar 2.000–3.000 km lagi.'),
(1,1,'2026-07-02','Ganti kampas rem',22900,85000,'Kampas rem depan dan belakang diganti','Bengkel Jaya Motor','Ganti kampas rem depan & belakang, bersihkan kaliper, setel tuas rem','Kampas lama sudah tipis (kurang dari 1 mm).'),
(1,1,'2026-04-18','Servis berkala',21150,150000,'Servis berkala rutin','Bengkel Resmi AHASS','Ganti oli, bersihkan filter udara dan injektor, cek CVT, setel rem dan cek kelistrikan','Semua komponen dalam kondisi baik.'),
(1,1,'2026-02-05','Ganti ban belakang',19600,240000,'Ban belakang diganti baru','Toko Ban Sentosa','Pasang ban belakang 90/90-14 tubeless, balancing, atur tekanan angin','Ban lama aus tidak rata.'),
(1,1,'2026-01-10','Ganti filter udara',18900,35000,'Filter udara diganti','Bengkel Jaya Motor','Ganti filter udara baru dan bersihkan rumah filter','Filter lama kotor dan berdebu.'),
(1,1,'2025-11-22','Ganti busi',17800,25000,'Busi diganti','Bengkel Jaya Motor','Ganti busi baru dan cek celah elektroda','Tarikan mesin kembali halus.'),
(1,1,'2025-10-05','Ganti oli mesin',17200,65000,'Ganti oli mesin rutin','Bengkel Resmi AHASS','Kuras oli lama, isi oli baru 0,8 L','Tidak ada temuan lain.'),
(1,1,'2025-08-14','Servis CVT',16000,120000,'Servis CVT','Bengkel Resmi AHASS','Bersihkan ruang CVT, cek roller dan V-belt, beri pelumas','V-belt masih layak pakai.'),
(1,1,'2025-07-01','Ganti aki',15100,180000,'Aki diganti baru','Toko Aki Makmur','Ganti aki 12V 3,5Ah dan cek sistem pengisian','Sebelumnya starter terasa berat.'),
(1,1,'2025-05-20','Servis berkala',13900,150000,'Servis berkala rutin','Bengkel Resmi AHASS','Ganti oli, bersihkan filter udara, cek kelistrikan dan rem','Kondisi kendaraan baik.'),
(1,1,'2025-03-08','Ganti oli mesin',12600,60000,'Ganti oli mesin rutin','Bengkel Jaya Motor','Kuras oli lama, isi oli baru 0,8 L','Tidak ada temuan lain.'),
(1,1,'2025-01-15','Ganti kampas rem',11000,80000,'Kampas rem depan diganti','Bengkel Jaya Motor','Ganti kampas rem depan dan setel rem','Kampas lama sudah aus.');

INSERT INTO pengingat (user_id, judul, tanggal, km) VALUES
(1,'Ganti oli mesin', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 27000),
(1,'Servis berkala',  DATE_ADD(CURDATE(), INTERVAL 90 DAY), 30000);
