<?php
// Database Configuration

class Database {
    private $host = 'localhost';
    private $db_name = 'mvc_simple';
    private $username = 'root';
    private $password = '';
    private $conn;
    
    // Get database connection
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
    
    // Create database and table if not exists
    public function initializeDatabase() {
        try {
            // Connect to MySQL without specifying database
            $conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if not exists
            $conn->exec("CREATE DATABASE IF NOT EXISTS " . $this->db_name);
            
            // Connect to the created database
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create users table if not exists
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            $this->conn->exec($sql);
            
            // Insert sample data if table is empty
            $count = $this->conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
            if ($count == 0) {
                $this->conn->exec("INSERT INTO users (name, email) VALUES 
                    ('John Doe', 'john@example.com'),
                    ('Jane Smith', 'jane@example.com'),
                    ('Bob Johnson', 'bob@example.com')");
            }
            
            return true;
        } catch(PDOException $exception) {
            echo "Database initialization error: " . $exception->getMessage();
            return false;
        }
    }
}