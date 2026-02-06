-- =========================================
-- DML : DATA AWAL & CONTOH OPERASI
-- Aplikasi Pengaduan Sarana Sekolah
-- =========================================

USE ukk_pengaduan_sekolah;

-- -----------------------------------------
-- INSERT USERS
-- -----------------------------------------
INSERT INTO users (nama, username, password, role)
VALUES ('Admin Sistem', 'admin', 'admin123', 'admin');

INSERT INTO users (nis, nama, kelas, password, role)
VALUES 
('12345', 'Ahmad Fauzi', 'XII RPL 1', 'siswa123', 'siswa'),
('12346', 'Siti Aminah', 'XII RPL 2', 'siswa123', 'siswa');

-- -----------------------------------------
-- INSERT KATEGORI
-- -----------------------------------------
INSERT INTO kategori (ket_kategori)
VALUES
('Ruang Kelas'),
('Laboratorium'),
('Toilet'),
('Perpustakaan'),
('Lapangan');

-- -----------------------------------------
-- INSERT ASPIRASI
-- -----------------------------------------
INSERT INTO aspirasi (id_user, id_kategori, lokasi, isi_aspirasi)
VALUES
(2, 1, 'Ruang Kelas XII RPL 1', 'Lampu di kelas sering mati'),
(3, 3, 'Toilet Belakang', 'Air tidak mengalir');

-- -----------------------------------------
-- UPDATE STATUS ASPIRASI
-- -----------------------------------------
UPDATE aspirasi
SET status = 'Proses'
WHERE id_aspirasi = 1;

-- -----------------------------------------
-- INSERT FEEDBACK
-- -----------------------------------------
INSERT INTO feedback (id_aspirasi, id_user, isi_feedback)
VALUES
(1, 1, 'Akan segera dicek oleh petugas sarana'),
(2, 1, 'Sedang menunggu perbaikan instalasi air');

-- -----------------------------------------
-- QUERY HISTORI ASPIRASI SISWA
-- -----------------------------------------
SELECT a.id_aspirasi, k.ket_kategori, a.lokasi, a.status, a.created_at
FROM aspirasi a
JOIN kategori k ON a.id_kategori = k.id_kategori
WHERE a.id_user = 2;

-- -----------------------------------------
-- QUERY DETAIL ASPIRASI + FEEDBACK
-- -----------------------------------------
SELECT a.isi_aspirasi, a.status, f.isi_feedback, f.created_at
FROM aspirasi a
LEFT JOIN feedback f 
    ON a.id_aspirasi = f.id_aspirasi
WHERE a.id_aspirasi = 1;

