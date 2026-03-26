-- TABLE PROFILE
CREATE TABLE profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    description TEXT,
    hero_image VARCHAR(255),
    about_image VARCHAR(255)
);

INSERT INTO profile (name, description, hero_image, about_image) VALUES
('Muhammad Nur Alfian', 'Domisili: Samarinda • Fokus: Beribadah • Status: Berjuang di jalan yang benar', 'foto2.jpeg', 'foto.jpeg');


-- TABLE CONTACT
CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    instagram VARCHAR(100),
    whatsapp VARCHAR(20),
    email VARCHAR(100)
);

INSERT INTO contact (instagram, whatsapp, email) VALUES
('mn_alfiann', '085173038877', 'alfianmuhammad1706@gmail.com');


-- TABLE SKILLS
CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    persen INT
);

INSERT INTO skills (nama, persen) VALUES
('Komunikasi', 85),
('Manajemen Waktu', 90),
('Analisis dan Pemecahan Masalah', 85);


-- TABLE EXPERIENCES
CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year VARCHAR(50),
    title VARCHAR(255),
    desc_text TEXT
);

INSERT INTO experiences (year, title, desc_text) VALUES
('2023', 'Ketua Panitia Halal Bihalal Santri Asal Kalimantan (Bontang)', 'Mengkoordinasi seluruh rangkaian acara, panitia, dan kebutuhan kegiatan.'),
('2024', 'Ketua Panitia InfoS Safari Ramadhan', 'Mengelola tim dan memastikan kegiatan berjalan sesuai rencana.'),
('2024', 'Koordinator Perlengkapan Pengabdian Masyarakat (Tanah Merah)', 'Bertanggung jawab atas kebutuhan perlengkapan dan logistik kegiatan.'),
('2015', 'Juara Lomba Tenis Meja Antar Sekolah Tingkat SD (Bontang)', 'Meraih juara pada kompetisi tenis meja tingkat SD antar sekolah.');


-- TABLE STUDIES
CREATE TABLE studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year VARCHAR(50),
    title VARCHAR(255),
    desc_text TEXT
);

INSERT INTO studies (year, title, desc_text) VALUES
('2017 – 2020', 'MTs DDI Mangkoso', 'Menempuh pendidikan tingkat MTs.'),
('2021 – 2024', 'MA DDI Mangkoso', 'Menempuh pendidikan tingkat MA.'),
('2024 – Sekarang', 'Universitas Mulawarman', 'Melanjutkan pendidikan perguruan tinggi.');


-- TABLE CERTIFICATES
CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    issuer VARCHAR(255),
    year VARCHAR(100),
    number VARCHAR(255),
    image VARCHAR(255)
);

INSERT INTO certificates (title, issuer, year, number, image) VALUES
('Anggota Department Relations and Community Services', 'INFORSA – Fakultas Teknik Universitas Mulawarman', '19 Februari 2025 – 31 Desember 2025', 'No. 1539/KEPENGURUSAN2025/INFORSA/2026', 'gambar3.jpeg'),
('Koordinator Perlengkapan – Inforsa Mengabdi', 'INFORSA – Fakultas Teknik Universitas Mulawarman', '4 September 2025 – 5 Oktober 2025', 'No. 11503/UN17.9/DL.07.00/2025', 'gambar4.jpeg');