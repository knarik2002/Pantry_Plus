<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); 
ini_set('log_errors', 1);

require_once '../config.php';
require_once '../Database.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $db = Database::getInstance();
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $_GET['action'] ?? '';
    
    if ($action === 'verify') {
        $login = trim($input['login'] ?? '');
        $recoveryKey = trim($input['recovery_key'] ?? '');
        
        if (empty($login) || strlen($recoveryKey) !== 6) {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
            exit;
        }
        
        $userData = $db->fetch(
            "SELECT id, username FROM users WHERE username = ? OR email = ?",
            [$login, $login]
        );
        
        if (!$userData) {
            echo json_encode(['success' => false, 'message' => 'Пользователь не найден']);
            exit;
        }
       
        $keyData = $db->fetch(
            "SELECT recovery_key FROM recovery_keys WHERE user_id = ? AND recovery_key = ?",
            [$userData['id'], $recoveryKey]
        );
        
        if (!$keyData) {
            echo json_encode(['success' => false, 'message' => 'Неверный ключ восстановления']);
            exit;
        }
        
        $resetToken = bin2hex(random_bytes(32));
        $db->execute(
            "INSERT INTO user_sessions (user_id, session_token, device_info, ip_address) VALUES (?, ?, 'password_reset', ?)",
            [$userData['id'], $resetToken, $_SERVER['REMOTE_ADDR'] ?? '']
        );
        
        echo json_encode(['success' => true, 'token' => $resetToken]);
        
    } elseif ($action === 'reset') {
        $token = $input['token'] ?? '';
        $newPassword = $input['new_password'] ?? '';
        
        if (empty($token) || strlen($newPassword) < 6) {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
            exit;
        }
        
        $sessionData = $db->fetch(
            "SELECT user_id FROM user_sessions WHERE session_token = ? AND device_info = 'password_reset'",
            [$token]
        );
        
        if (!$sessionData) {
            echo json_encode(['success' => false, 'message' => 'Токен недействителен или истек']);
            exit;
        }
        
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $db->execute("UPDATE users SET password_hash = ? WHERE id = ?", [$passwordHash, $sessionData['user_id']]);
        $db->execute("DELETE FROM user_sessions WHERE session_token = ?", [$token]);
        
        echo json_encode(['success' => true, 'message' => 'Пароль изменен']);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Unknown action']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>