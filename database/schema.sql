-- Basis Data Aplikasi Antrean & Pendaftaran Klinik Hewan
-- Studi Kasus 1: Klinik Hewan (UAP Pemrograman API)

CREATE DATABASE IF NOT EXISTS klinik_hewan
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE klinik_hewan;

-- 1. Tabel petugas klinik (hanya petugas yang boleh login)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role ENUM('admin', 'petugas', 'dokter') NOT NULL DEFAULT 'petugas',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel data hewan pasien & pemiliknya
CREATE TABLE IF NOT EXISTS pets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  species VARCHAR(50) NOT NULL,
  age VARCHAR(50) NOT NULL,
  owner_name VARCHAR(100) NOT NULL,
  owner_phone VARCHAR(25) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pet_name (name),
  INDEX idx_owner_phone (owner_phone)
) ENGINE=InnoDB;

-- 3. Tabel kunjungan & antrean
-- Catatan: Data kunjungan TIDAK boleh dihapus (ON DELETE RESTRICT), hanya boleh ditandai 'batal'.
CREATE TABLE IF NOT EXISTS visits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pet_id INT NOT NULL,
  registered_by INT NULL,
  complaint_raw TEXT NOT NULL,
  complaint_summary TEXT NULL,
  urgency ENUM('rendah', 'sedang', 'darurat') NOT NULL DEFAULT 'rendah',
  ai_suggested_urgency ENUM('rendah', 'sedang', 'darurat') NULL,
  ai_used TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('menunggu', 'diperiksa', 'selesai', 'batal') NOT NULL DEFAULT 'menunggu',
  visit_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_visits_pet (pet_id),
  INDEX idx_visits_user (registered_by),
  INDEX idx_queue_order (status, urgency, visit_date),
  CONSTRAINT fk_visits_pet FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT,
  CONSTRAINT fk_visits_user FOREIGN KEY (registered_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Data Petugas (Password bukan 'klinik123')
-- carol : CarolKlinik#26
-- steve : SteveDokter#26
INSERT INTO users (username, password_hash, full_name, role) VALUES
('carol', '$2y$10$FcRVO6wJ.2do94atC64.DuuB0dpHHBjDGpfWVvM6yIPYRpvI.4oGy', 'Carol (Resepsionis)', 'petugas'),
('steve', '$2y$10$/zLikWwcwFMqzzuc98Wa2u1Tk6UQMjAqZ1cx5zpveNFP5JjQO8B.C', 'drh. Steve', 'dokter')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- Seed Data Contoh Pasien (termasuk beberapa hewan bernama Milo untuk simulasi pencarian)
INSERT INTO pets (id, name, species, age, owner_name, owner_phone) VALUES
(1, 'Milo', 'Kucing', '2 tahun', 'Budi Santoso', '081234567801'),
(2, 'Milo', 'Anjing', '4 tahun', 'Siti Aminah', '081298765432'),
(3, 'Mochi', 'Kucing', '1 tahun', 'Rina Wijaya', '085611223344'),
(4, 'Boba', 'Kelinci', '8 bulan', 'Andi Pratama', '081355667788')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Seed Data Contoh Kunjungan & Antrean
INSERT INTO visits (pet_id, registered_by, complaint_raw, complaint_summary, urgency, ai_suggested_urgency, ai_used, status, visit_date) VALUES
(1, 1, 'Kucing hanya mau potong kuku rutin dan cek telinga.', 'Potong kuku rutin dan pemeriksaan telinga.', 'rendah', 'rendah', 1, 'menunggu', DATE_SUB(NOW(), INTERVAL 25 MINUTE)),
(4, 1, 'Kelinci sejak kemarin makan berkurang sedikit, masih aktif bergerak.', 'Nafsu makan kelinci sedikit menurun sejak kemarin, kondisi masih aktif.', 'sedang', 'sedang', 1, 'menunggu', DATE_SUB(NOW(), INTERVAL 15 MINUTE)),
(2, 1, 'Anjing tiba-tiba kejang selama 2 menit di rumah dan terlihat lemas.', 'Anjing mengalami kejang selama 2 menit dan tampak lemas.', 'darurat', 'darurat', 1, 'menunggu', DATE_SUB(NOW(), INTERVAL 5 MINUTE)),
(3, 1, 'Kucing vaksinasi tahunan bulan lalu.', 'Vaksinasi tahunan rutin.', 'rendah', 'rendah', 0, 'selesai', DATE_SUB(NOW(), INTERVAL 30 DAY));
