--
-- Struktur Tabel untuk Jadwal Pelajaran (jadwal)
--
CREATE TABLE jadwal (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    
    -- Foreign Keys
    kelas_id INT(11) UNSIGNED NOT NULL COMMENT 'Relasi ke tabel kelas (rombongan belajar)',
    mapel_id INT(11) UNSIGNED NOT NULL COMMENT 'Relasi ke tabel kurikulum (mata pelajaran)',
    guru_id INT(11) UNSIGNED NOT NULL COMMENT 'Relasi ke tabel guru (pengajar)',
    
    -- Detail Jadwal
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL COMMENT 'Waktu mulai pelajaran (HH:MM:SS)',
    jam_selesai TIME NOT NULL COMMENT 'Waktu selesai pelajaran (HH:MM:SS)',
    
    -- Metadata
    tahun_ajaran VARCHAR(9) NOT NULL DEFAULT '2024/2025' COMMENT 'Tahun Ajaran Aktif',
    created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    PRIMARY KEY (id),
    
    -- UNIQUE INDEX: Mencegah jadwal yang bentrok untuk kelas yang sama
    -- (Satu kelas tidak boleh memiliki dua pelajaran di hari dan jam yang sama)
    UNIQUE KEY ux_jadwal_bentrok (kelas_id, hari, jam_mulai), 

    -- Foreign Key Constraints
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES kurikulum(id) ON DELETE RESTRICT, -- RESTRICT agar mapel tidak hilang jika masih ada jadwal
    FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE RESTRICT -- RESTRICT agar guru tidak hilang jika masih ada jadwal

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;