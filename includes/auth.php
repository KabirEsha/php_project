<?php
require_once __DIR__ . '/../config/database.php';

class Auth {
    private $connection;
    
    public function __construct() {
        $this->connection = getConnection();
    }
    
    // User registration
    public function register($username, $email, $password, $full_name, $phone = '', $address = '') {
        // Check if user already exists
        $username = mysqli_real_escape_string($this->connection, $username);
        $email = mysqli_real_escape_string($this->connection, $email);
        
        $check_query = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($this->connection, $check_query);
        
        if (!$check_result) {
            return ['success' => false, 'message' => 'Registration failed: ' . mysqli_error($this->connection)];
        }
        
        if (mysqli_num_rows($check_result) > 0) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Escape values
        $full_name = mysqli_real_escape_string($this->connection, $full_name);
        $phone = mysqli_real_escape_string($this->connection, $phone);
        $address = mysqli_real_escape_string($this->connection, $address);
        
        // Insert new user
        $insert_query = "INSERT INTO users (username, email, password, full_name, phone, address) ";
        $insert_query .= "VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone', '$address')";
        
        $insert_result = mysqli_query($this->connection, $insert_query);
        
        if (!$insert_result) {
            return ['success' => false, 'message' => 'Registration failed: ' . mysqli_error($this->connection)];
        }
        
        return ['success' => true, 'message' => 'Registration successful'];
    }
    
    // User login
    public function login($username, $password, $remember_me = false) {
        $username = mysqli_real_escape_string($this->connection, $username);
        
        $query = "SELECT id, username, email, password, full_name, role FROM users WHERE username = '$username' OR email = '$username'";
        $result = mysqli_query($this->connection, $query);
        
        if (!$result) {
            return ['success' => false, 'message' => 'Login failed: ' . mysqli_error($this->connection)];
        }
        
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                
                // Set remember me cookie if requested
                if ($remember_me) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                    
                    $token = mysqli_real_escape_string($this->connection, $token);
                    $user_id = $user['id'];
                    
                    // Store token in database
                    $update_query = "UPDATE users SET remember_token = '$token' WHERE id = $user_id";
                    mysqli_query($this->connection, $update_query);
                }
                
                return ['success' => true, 'message' => 'Login successful', 'user' => $user];
            } else {
                return ['success' => false, 'message' => 'Invalid username or password'];
            }
        } else {
            return ['success' => false, 'message' => 'Invalid username or password'];
        }
    }
    
    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    // Check if user is admin
    public function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['role'] === 'admin';
    }
    
    // Get current user data
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email'],
                'full_name' => $_SESSION['full_name'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }
    
    // Logout user
    public function logout() {
        // Clear session
        session_unset();
        session_destroy();
        
        // Clear remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    // Check remember me token
    public function checkRememberToken() {
        if (isset($_COOKIE['remember_token']) && !$this->isLoggedIn()) {
            $token = mysqli_real_escape_string($this->connection, $_COOKIE['remember_token']);
            
            $query = "SELECT id, username, email, full_name, role FROM users WHERE remember_token = '$token'";
            $result = mysqli_query($this->connection, $query);
            
            if ($result && mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                return true;
            }
        }
        return false;
    }
}
?>
