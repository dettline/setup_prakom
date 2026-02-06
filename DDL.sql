-- =========================================
-- DDL : STRUKTUR DATABASE
-- Aplikasi Pengaduan Sarana Sekolah
-- =========================================

CREATE TABLE tb_kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------
-- TABEL USERS
-- -----------------------------------------
CREATE TABLE tb_users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NULL,
    nama VARCHAR(100) NOT NULL,
    id_kelas INT NOT NULL,
    username VARCHAR(50) NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'siswa') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_kelas_user
        FOREIGN KEY (id_kelas)
        REFERENCES tb_kelas(id_kelas)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------
-- TABEL KATEGORI
-- -----------------------------------------
CREATE TABLE tb_kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    ket_kategori VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------
-- TABEL ASPIRASI
-- -----------------------------------------
CREATE TABLE tb_aspirasi (
    id_aspirasi INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kategori INT NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    isi_aspirasi TEXT NOT NULL,
    status ENUM('Menunggu', 'Proses', 'Selesai') DEFAULT 'Menunggu',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP 
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_aspirasi_user
        FOREIGN KEY (id_user)
        REFERENCES tb_users(id_user)
        ON DELETE CASCADE,

    CONSTRAINT fk_aspirasi_kategori
        FOREIGN KEY (id_kategori)
        REFERENCES tb_kategori(id_kategori)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------
-- TABEL FEEDBACK
-- -----------------------------------------
CREATE TABLE tb_feedback (
    id_feedback INT AUTO_INCREMENT PRIMARY KEY,
    id_aspirasi INT NOT NULL,
    id_user INT NOT NULL,
    isi_feedback TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_feedback_aspirasi
        FOREIGN KEY (id_aspirasi)
        REFERENCES tb_aspirasi(id_aspirasi)
        ON DELETE CASCADE,

    CONSTRAINT fk_feedback_user
        FOREIGN KEY (id_user)
        REFERENCES tb_users(id_user)
        ON DELETE CASCADE
) ENGINE=InnoDB;

