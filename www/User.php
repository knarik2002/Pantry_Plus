<?php
require_once 'Database.php';

class User {
    private $db;
    private $userId;
    private $userData;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function register($username, $email, $password) {
        // Validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }
        
        if (strlen($username) < 3) {
            return ['success' => false, 'message' => 'Username must be at least 3 characters'];
        }
        
        // Check if user exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'User already exists'];
        }
        
        // Hash password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        // Avatar
        $avatar = 'https://ui-avatars.com/api/?name=' . urlencode($username) . '&background=10b981&color=fff&bold=true';
        
        // Create user
        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password_hash, avatar) 
            VALUES (?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$username, $email, $passwordHash, $avatar])) {
            $userId = $this->db->lastInsertId();
            return [
                'success' => true,
                'user_id' => $userId,
                'message' => 'Registration successful'
            ];
        }
        
        return ['success' => false, 'message' => 'Registration error'];
    }
    
    public function login($email, $password) {
        $stmt = $this->db->prepare("
            SELECT id, username, email, password_hash, avatar, level 
            FROM users 
            WHERE email = ? OR username = ?
        ");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Update last login
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        // Create session
        $sessionToken = bin2hex(random_bytes(32));
        $deviceInfo = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        
        $stmt = $this->db->prepare("
            INSERT INTO user_sessions (user_id, session_token, device_info, ip_address) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$user['id'], $sessionToken, $deviceInfo, $ipAddress]);
        
        unset($user['password_hash']);
        $user['session_token'] = $sessionToken;
        
        // Save to session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['session_token'] = $sessionToken;
        $_SESSION['user'] = $user;
        
        return [
            'success' => true,
            'user' => $user,
            'message' => 'Login successful'
        ];
    }
    
    public function logout($sessionToken = null) {
        $token = $sessionToken ?? $_SESSION['session_token'] ?? '';
        
        if ($token) {
            $stmt = $this->db->prepare("DELETE FROM user_sessions WHERE session_token = ?");
            $stmt->execute([$token]);
        }
        
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function validateSession($sessionToken = null) {
        $token = $sessionToken ?? $_SESSION['session_token'] ?? '';
        
        if (!$token) {
            return ['success' => false, 'message' => 'Session not found'];
        }
        
        $stmt = $this->db->prepare("
            SELECT u.id, u.username, u.email, u.avatar, u.level, u.created_at
            FROM users u
            JOIN user_sessions s ON u.id = s.user_id
            WHERE s.session_token = ?
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid session'];
        }
        
        // Update activity
        $stmt = $this->db->prepare("
            UPDATE user_sessions 
            SET last_activity = NOW() 
            WHERE session_token = ?
        ");
        $stmt->execute([$token]);
        
        $this->userId = $user['id'];
        $this->userData = $user;
        
        return ['success' => true, 'user' => $user];
    }
    
    public function getUserId() {
        return $this->userId ?? $_SESSION['user_id'] ?? null;
    }
    
    public function getUserData() {
        return $this->userData ?? $_SESSION['user'] ?? null;
    }
    
    public function updateProfile($userId, $data) {
        $allowed = ['username', 'email', 'avatar'];
        $updates = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowed)) {
                $updates[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($updates)) {
            return ['success' => false, 'message' => 'No fields to update'];
        }
        
        $values[] = $userId;
        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
        
        if ($this->db->execute($sql, $values)) {
            return ['success' => true, 'message' => 'Profile updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Profile update error'];
    }
    
    public function changePassword($userId, $oldPassword, $newPassword) {
        $user = $this->db->fetch("SELECT password_hash FROM users WHERE id = ?", [$userId]);
        
        if (!$user || !password_verify($oldPassword, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Incorrect current password'];
        }
        
        if (strlen($newPassword) < 6) {
            return ['success' => false, 'message' => 'New password must be at least 6 characters'];
        }
        
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        
        if ($this->db->execute("UPDATE users SET password_hash = ? WHERE id = ?", [$newHash, $userId])) {
            return ['success' => true, 'message' => 'Password changed successfully'];
        }
        
        return ['success' => false, 'message' => 'Password change error'];
    }
}
?>