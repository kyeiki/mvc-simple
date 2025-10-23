<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVC Flow - Database Structure</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        .flow-diagram {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .component {
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            color: white;
            min-width: 120px;
        }
        .controller {
            background-color: #007bff;
        }
        .model {
            background-color: #28a745;
        }
        .view {
            background-color: #ffc107;
            color: #212529;
        }
        .database {
            background-color: #dc3545;
        }
        .arrow {
            font-size: 24px;
            color: #666;
        }
        .sql-code {
            background-color: #f4f4f4;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            margin: 15px 0;
        }
        .table-structure {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table-structure th, .table-structure td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .table-structure th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .step {
            margin: 10px 0;
            padding: 10px;
            border-left: 4px solid #007bff;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>MVC Pattern & Database Structure</h1>
        
        <h2>Alur Data MVC dengan Database</h2>
        <div class="flow-diagram">
            <div class="component view">View</div>
            <div class="arrow">↔</div>
            <div class="component controller">Controller</div>
            <div class="arrow">↔</div>
            <div class="component model">Model</div>
            <div class="arrow">↔</div>
            <div class="component database">Database</div>
        </div>
        
        <h2>Struktur Database MySQL</h2>
        
        <h3>1. Koneksi Database</h3>
        <div class="sql-code">Host: localhost
Database: mvc_simple
Username: root
Password: (kosong)</div>
        
        <h3>2. Struktur Tabel</h3>
        <table class="table-structure">
            <tr>
                <th>Kolom</th>
                <th>Tipe</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                <td>id</td>
                <td>INT AUTO_INCREMENT</td>
                <td>Primary Key, ID unik untuk setiap pengguna</td>
            </tr>
            <tr>
                <td>name</td>
                <td>VARCHAR(100)</td>
                <td>Nama pengguna, maksimal 100 karakter</td>
            </tr>
            <tr>
                <td>email</td>
                <td>VARCHAR(100)</td>
                <td>Email pengguna, maksimal 100 karakter</td>
            </tr>
            <tr>
                <td>created_at</td>
                <td>TIMESTAMP</td>
                <td>Waktu pembuatan record, otomatis</td>
            </tr>
        </table>
        
        <h3>3. SQL Query yang Digunakan</h3>
        
        <h4>CREATE TABLE</h4>
        <div class="sql-code">CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);</div>
        
        <h4>INSERT (Create)</h4>
        <div class="sql-code">INSERT INTO users (name, email) VALUES ('John Doe', 'john@example.com');</div>
        
        <h4>SELECT (Read)</h4>
        <div class="sql-code">-- Ambil semua data
SELECT * FROM users ORDER BY created_at DESC;

-- Ambil data berdasarkan ID
SELECT * FROM users WHERE id = 1;</div>
        
        <h4>UPDATE (Update)</h4>
        <div class="sql-code">UPDATE users SET name = 'New Name', email = 'new@email.com' WHERE id = 1;</div>
        
        <h4>DELETE (Delete)</h4>
        <div class="sql-code">DELETE FROM users WHERE id = 1;</div>
        
        <h2>Hubungan MVC dengan Database</h2>
        
        <div class="step">
            <strong>1. Controller menerima request</strong> dari user melalui URL
        </div>
        
        <div class="step">
            <strong>2. Controller memanggil Model</strong> untuk operasi database
        </div>
        
        <div class="step">
            <strong>3. Model menjalankan SQL query</strong> ke database MySQL
        </div>
        
        <div class="step">
            <strong>4. Database mengembalikan data</strong> ke Model
        </div>
        
        <div class="step">
            <strong>5. Model mengolah data</strong> dan mengembalikan ke Controller
        </div>
        
        <div class="step">
            <strong>6. Controller mengirim data ke View</strong> untuk ditampilkan
        </div>
        
        <div class="step">
            <strong>7. View menampilkan halaman HTML</strong> kepada user
        </div>
        
        <h2>Cara Setup Database</h2>
        <p>Ada 2 cara untuk setup database:</p>
        <ol>
            <li><strong>Otomatis</strong>: Buka <a href="../setup.php">setup.php</a> di browser</li>
            <li><strong>Manual</strong>: Import file <a href="../database_structure.sql">database_structure.sql</a> melalui phpMyAdmin</li>
        </ol>
    </div>
</body>
</html>