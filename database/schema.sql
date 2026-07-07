CREATE DATABASE IF NOT EXISTS digifeb_db;
USE digifeb_db;

-- Tabel Users untuk Autentikasi
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Profil Customer (Terpisah)
CREATE TABLE customer_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Layanan
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('video', 'foto') NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255)
);

-- Tabel Bookings
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    booking_date DATE NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Tabel Portofolio
CREATE TABLE portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin
INSERT INTO users (username, password, role) VALUES ('admin', MD5('admin123'), 'admin');

-- Insert Sample Services
INSERT INTO services (category, name, description, price, image_url) VALUES 
('video', 'Video Dokumenter', 'Produksi video dokumenter dengan riset, wawancara narasumber, dan sinematografi yang menceritakan sebuah kisah, profil tokoh, atau isu secara mendalam dan otentik.', 1500000, 'images/services/video-dokumenter.jpg'),
('video', 'After Movie', 'Rangkuman sinematik acara Anda (pernikahan, ulang tahun, seminar, gathering) dalam highlight video singkat yang emosional dan berkesan untuk dikenang.', 2000000, 'images/services/after-movie.jpg'),
('video', 'Company Profile', 'Video profil perusahaan/instansi yang profesional untuk memperkenalkan visi, produk, dan keunggulan bisnis Anda kepada klien maupun investor.', 3000000, 'images/services/company-profile.jpg'),
('video', 'Assignment Video', 'Video untuk kebutuhan tugas sekolah, kuliah, maupun kompetisi/lomba, dikerjakan dengan konsep kreatif dan proses editing yang rapi sesuai brief.', 500000, 'images/services/assignment-video.jpg'),
('foto', 'Basic', 'Foto ijazah standar untuk siswa SD, SMP, dan SMA dengan latar polos dan hasil cetak rapi sesuai ketentuan sekolah.', 50000, 'images/services/foto-basic.jpg'),
('foto', 'Pro', 'Foto ijazah dengan retouching wajah dan pencahayaan yang lebih baik, hasil lebih halus dan tetap formal sesuai standar kelulusan.', 100000, 'images/services/foto-pro.jpg'),
('foto', 'Pro+', 'Foto ijazah kelas premium dengan retouching penuh, opsi cetak tambahan, dan pengerjaan prioritas — cocok untuk momen kelulusan yang berkesan.', 150000, 'images/services/foto-proplus.jpg');

-- Insert Sample Portfolio
INSERT INTO portfolio (title, content, image_url) VALUES
('Dokumenter Tenun Samawa', 'Video dokumenter yang mengangkat proses pembuatan kain tenun khas Sumbawa oleh para pengrajin lokal, menyoroti nilai budaya dan ketekunan di balik setiap helai kain. Diproduksi dengan riset lapangan dan wawancara langsung bersama para penenun.', 'images/portfolio/dokumenter-tenun-samawa.jpg'),
('After Movie Pernikahan di Sumbawa', 'Highlight sinematik dari resepsi pernikahan klien di Sumbawa Besar, merangkum momen sakral dan bahagia dalam satu video singkat yang penuh emosi untuk dikenang keluarga.', 'images/portfolio/wedding-aftermovie-sumbawa.jpg'),
('Company Profile UMKM Mitra Daerah', 'Video profil perusahaan untuk salah satu UMKM mitra di Sumbawa, menampilkan proses produksi, keunggulan produk, dan testimoni pelanggan untuk mendukung ekspansi bisnis mereka.', 'images/portfolio/company-profile-corporate.jpg'),
('Juara Video Kreatif Tingkat Provinsi', 'Video assignment yang digarap bersama siswa SMA untuk kompetisi video kreatif tingkat provinsi, berhasil meraih juara berkat konsep cerita dan eksekusi editing yang matang.', 'images/portfolio/juara-video-kreatif.jpg'),
('Sesi Foto Ijazah Musim Wisuda', 'Sesi foto ijazah massal untuk siswa kelulusan tingkat SMA, dikerjakan dengan layanan Pro agar hasil foto terlihat rapi, natural, dan sesuai standar sekolah.', 'images/portfolio/foto-ijazah-wisuda.jpg');
