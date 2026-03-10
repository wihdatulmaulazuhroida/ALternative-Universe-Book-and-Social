-- Database: au_aboutme
-- Theme: Interactive About Me Book

CREATE DATABASE IF NOT EXISTS au_aboutme2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE au_aboutme2;

-- Table: characters
CREATE TABLE IF NOT EXISTS characters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    mbti VARCHAR(10),
    bio TEXT,
    fun_fact TEXT,
    playlist VARCHAR(255),
    quote TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO characters (nama, foto, mbti, bio, fun_fact, playlist, quote) VALUES
('Dipta Pratama', 'dipta.jpg', 'ENTJ',
'Orang yang lebih suka eksekusi daripada wacana. Fokus dan jarang setengah-setengah.',
'Bangun pagi bukan karena rajin, tapi karena gak bisa tidur lagi.',
'Instrumental Focus Playlist',
'"Kalau bisa dibuat rapi, kenapa dibikin ribet."'),

('Arlo Mahendra', 'arlo.jpg', 'ENTJ',
'Terbiasa jadi penanggung jawab. Tenang dan langsung ke solusi.',
'Jarang panik, tapi selalu siap plan cadangan.',
'Alternative Rock Essentials',
'"Masalah ada untuk diselesaikan, bukan dipikirin doang."'),

('Afgan Pradana', 'afgan.jpg', 'ISFP',
'Pendiam, observatif, dan lebih nyaman kerja sendiri.',
'Bisa denger lagu yang sama berulang-ulang tanpa bosan.',
'Late Night Playlist',
'"Gak semua hal perlu dijelasin."'),

('Alfa Pradana', 'alfa.jpg', 'ESTP',
'Spontan, cepat ambil keputusan, dan gak suka drama panjang.',
'Pernah beli barang random cuma karena penasaran.',
'Hype Energy Mix',
'"Gas dulu, evaluasi nanti."'),

('Johan Adikara', 'johan.jpg', 'INFP',
'Suka mikir dalam dan nyatet hal kecil yang orang lain lewatin.',
'Punya catatan lebih banyak dari chat.',
'Indie Calm Session',
'"Kadang cukup diam dan lihat semuanya berjalan."'),

('Alisha Almahira', 'alisha.jpg', 'ENFJ',
'Realistis, peduli, dan tahu kapan harus tegas.',
'Kalau fokus bisa lupa waktu.',
'Study & Focus Pop',
'"Tetap rasional, tetap peduli."'),

('Amy Valentina', 'amy.jpg', 'INFJ',
'Tenang di luar, analitis di dalam. Jarang banyak bicara.',
'Overthinking-nya terstruktur.',
'Soft Acoustic Night',
'"Gak semua yang dipikirkan harus diucapkan."');