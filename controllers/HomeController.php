<?php
// Home Controller

require_once MODELS_PATH . '/UserModel.php';

class HomeController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    // Default method
    public function index() {
        // Get all users
        $users = $this->userModel->getAllUsers();
        
        // Load view with data
        require_once VIEWS_PATH . '/home.php';
    }
    
    // Show user details
    public function user($id = null) {
        if ($id === null) {
            echo "User ID is required";
            return;
        }
        
        $user = $this->userModel->getUserById($id);
        
        if ($user) {
            require_once VIEWS_PATH . '/user_detail.php';
        } else {
            echo "User not found";
        }
    }
    
    // Show create user form
    public function create() {
        require_once VIEWS_PATH . '/create_user.php';
    }
    
    // Process create user
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            
            if (empty($name) || empty($email)) {
                echo "Name and email are required";
                return;
            }
            
            if ($this->userModel->createUser($name, $email)) {
                // Redirect to home page
                header('Location: /mvc-simple/');
                exit;
            } else {
                echo "Failed to create user";
            }
        } else {
            echo "Invalid request method";
        }
    }
    
    // Show edit user form
    public function edit($id = null) {
        if ($id === null) {
            echo "User ID is required";
            return;
        }
        
        $user = $this->userModel->getUserById($id);
        
        if ($user) {
            require_once VIEWS_PATH . '/edit_user.php';
        } else {
            echo "User not found";
        }
    }
    
    // Process update user
    public function update($id = null) {
        if ($id === null) {
            echo "User ID is required";
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            
            if (empty($name) || empty($email)) {
                echo "Name and email are required";
                return;
            }
            
            if ($this->userModel->updateUser($id, $name, $email)) {
                // Redirect to home page
                header('Location: /mvc-simple/');
                exit;
            } else {
                echo "Failed to update user";
            }
        } else {
            echo "Invalid request method";
        }
    }
    
    // Delete user
    public function delete($id = null) {
        if ($id === null) {
            echo "User ID is required";
            return;
        }
        
        if ($this->userModel->deleteUser($id)) {
            // Redirect to home page
            header('Location: /mvc-simple/');
            exit;
        } else {
            echo "Failed to delete user";
        }
    }
}