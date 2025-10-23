<?php
// User Model

require_once CONFIG_PATH . '/database.php';

class UserModel {
    private $conn;
    private $table_name = "users";
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // Get all users
    public function getAllUsers() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get single user by ID
    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Create new user
    public function createUser($name, $email) {
        $query = "INSERT INTO " . $this->table_name . " (name, email) VALUES (:name, :email)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));
        
        // Bind values
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Update user
    public function updateUser($id, $name, $email) {
        $query = "UPDATE " . $this->table_name . " SET name = :name, email = :email WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));
        $id = htmlspecialchars(strip_tags($id));
        
        // Bind values
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":id", $id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
    
    // Delete user
    public function deleteUser($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $id = htmlspecialchars(strip_tags($id));
        
        // Bind values
        $stmt->bindParam(":id", $id);
        
        // Execute query
        if($stmt->execute()) {
            return true;
        }
        
        return false;
    }
}