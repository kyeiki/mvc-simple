<?php
// Database Setup Script

require_once 'config/database.php';

echo "<h1>MVC Simple - Database Setup</h1>";

$database = new Database();

if ($database->initializeDatabase()) {
    echo "<p style='color: green;'>✓ Database dan tabel berhasil dibuat!</p>";
    echo "<p>✓ Data sampel berhasil ditambahkan!</p>";
    echo "<p><a href='/mvc-simple/'>Klik di sini untuk membuka aplikasi</a></p>";
} else {
    echo "<p style='color: red;'>✗ Terjadi kesalahan saat setup database!</p>";
    echo "<p>Pastikan MySQL sudah berjalan dan konfigurasi database benar.</p>";
}
?>