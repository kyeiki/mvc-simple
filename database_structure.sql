-- MVC Simple Database Structure
-- File ini berisi struktur database untuk aplikasi MVC Simple

-- 1. Membuat database
CREATE DATABASE IF NOT EXISTS mvc_simple;

-- 2. Menggunakan database yang telah dibuat
USE mvc_simple;

-- 3. Membuat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Memasukkan data sampel
INSERT INTO users (name, email) VALUES 
    ('John Doe', 'john@example.com'),
    ('Jane Smith', 'jane@example.com'),
    ('Bob Johnson', 'bob@example.com');

-- 5. Menampilkan struktur tabel
DESCRIBE users;

-- 6. Menampilkan semua data
SELECT * FROM users;

/*
Penjelasan Struktur Database:

1. Database:
   - Nama: mvc_simple
   - Sistem DBMS: MySQL (kompatibel dengan Laragon)

2. Tabel: users
   - id: Primary key, auto increment, tipe INT
   - name: Nama pengguna, maksimal 100 karakter, tidak boleh kosong
   - email: Email pengguna, maksimal 100 karakter, tidak boleh kosong
   - created_at: Timestamp otomatis saat record dibuat

3. Koneksi Database di PHP:
   - Host: localhost
   - Username: root
   - Password: (kosong, default Laragon)
   - Database: mvc_simple

4. Query Dasar yang Digunakan:
   - SELECT: Mengambil data (getAllUsers, getUserById)
   - INSERT: Menambah data baru (createUser)
   - UPDATE: Mengubah data (updateUser)
   - DELETE: Menghapus data (deleteUser)

5. Cara Setup Database:
   - Otomatis melalui setup.php (http://localhost/mvc-simple/setup.php)
   - Manual melalui phpMyAdmin atau command line dengan file SQL ini
*/