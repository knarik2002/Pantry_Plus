<?php
require_once '../config.php';
require_once '../Database.php';
require_once '../User.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$user = new User();
$db = Database::getInstance();

// Проверяем авторизацию
$headers = getallheaders();
$sessionToken = $headers['Authorization'] ?? $_GET['token'] ?? $_POST['token'] ?? '';
$sessionToken = str_replace('Bearer ', '', $sessionToken);

$auth = $user->validateSession($sessionToken);
if (!$auth['success']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $auth['user']['id'];
$action = $_GET['action'] ?? '';

// =====================================================
// ПОЛУЧИТЬ КЛЮЧ ВОССТАНОВЛЕНИЯ
// =====================================================
if ($action === 'get_recovery_key') {
    $keyData = $db->fetch(
        "SELECT recovery_key FROM recovery_keys WHERE user_id = ?",
        [$userId]
    );
    
    if ($keyData) {
        echo json_encode([
            'success' => true,
            'recovery_key' => $keyData['recovery_key']
        ]);
    } else {
        // Создаем ключ если нет
        $newKey = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $db->execute(
            "INSERT INTO recovery_keys (user_id, recovery_key) VALUES (?, ?)",
            [$userId, $newKey]
        );
        
        echo json_encode([
            'success' => true,
            'recovery_key' => $newKey,
            'new' => true
        ]);
    }
}

// =====================================================
// СГЕНЕРИРОВАТЬ НОВЫЙ КЛЮЧ
// =====================================================
elseif ($action === 'regenerate_key') {
    $newKey = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    
    $exists = $db->fetch("SELECT id FROM recovery_keys WHERE user_id = ?", [$userId]);
    
    if ($exists) {
        $db->execute("UPDATE recovery_keys SET recovery_key = ? WHERE user_id = ?", [$newKey, $userId]);
    } else {
        $db->execute("INSERT INTO recovery_keys (user_id, recovery_key) VALUES (?, ?)", [$userId, $newKey]);
    }
    
    echo json_encode([
        'success' => true,
        'recovery_key' => $newKey,
        'message' => 'Новый ключ сгенерирован'
    ]);
}

// =====================================================
// ОБНОВИТЬ ПРОФИЛЬ
// =====================================================
elseif ($action === 'update_profile') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = trim($input['username'] ?? '');
    $email = trim($input['email'] ?? '');
    
    if (empty($username) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Все поля обязательны']);
        exit;
    }
    
    // Проверяем уникальность
    $exists = $db->fetch(
        "SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?",
        [$username, $email, $userId]
    );
    
    if ($exists) {
        echo json_encode(['success' => false, 'message' => 'Имя или email уже заняты']);
        exit;
    }
    
    $db->execute(
        "UPDATE users SET username = ?, email = ?, updated_at = NOW() WHERE id = ?",
        [$username, $email, $userId]
    );
    
    // Обновляем сессию
    $_SESSION['user']['username'] = $username;
    $_SESSION['user']['email'] = $email;
    
    echo json_encode(['success' => true, 'message' => 'Профиль обновлен']);
}

// =====================================================
// СМЕНИТЬ ПАРОЛЬ
// =====================================================
elseif ($action === 'change_password') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $oldPassword = $input['old_password'] ?? '';
    $newPassword = $input['new_password'] ?? '';
    
    if (empty($oldPassword) || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'Все поля обязательны']);
        exit;
    }
    
    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'message' => 'Пароль минимум 6 символов']);
        exit;
    }
    
    // Проверяем старый пароль
    $userData = $db->fetch("SELECT password_hash FROM users WHERE id = ?", [$userId]);
    
    if (!$userData || !password_verify($oldPassword, $userData['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Неверный текущий пароль']);
        exit;
    }
    
    // Обновляем
    $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
    $db->execute("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?", [$newHash, $userId]);
    
    echo json_encode(['success' => true, 'message' => 'Пароль изменен']);
}

// =====================================================
// ОБНОВИТЬ АВАТАР (URL)
// =====================================================
elseif ($action === 'update_avatar') {
    $input = json_decode(file_get_contents('php://input'), true);
    $avatarUrl = $input['avatar'] ?? '';
    
    if (empty($avatarUrl)) {
        echo json_encode(['success' => false, 'message' => 'URL аватара обязателен']);
        exit;
    }
    
    $db->execute("UPDATE users SET avatar = ?, updated_at = NOW() WHERE id = ?", [$avatarUrl, $userId]);
    $_SESSION['user']['avatar'] = $avatarUrl;
    
    echo json_encode(['success' => true, 'message' => 'Аватар обновлен']);
}

// =====================================================
// ЗАГРУЗИТЬ СВОЙ АВАТАР (ФАЙЛ)
// =====================================================
elseif ($action === 'upload_avatar') {
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $error = $_FILES['avatar']['error'] ?? 'no file';
        echo json_encode(['success' => false, 'message' => 'Файл не загружен. Ошибка: ' . $error]);
        exit;
    }
    
    $file = $_FILES['avatar'];
    
    // Проверка размера (2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Файл слишком большой (макс 2MB)']);
        exit;
    }
    
    // Проверка типа
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mimeType, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Неверный формат. Допустимы: JPG, PNG, WEBP']);
        exit;
    }
    
    // Создаем папку
    $uploadDir = __DIR__ . '/../uploads/avatars/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Удаляем старый аватар
    $oldAvatar = $db->fetch("SELECT avatar FROM users WHERE id = ?", [$userId]);
    if ($oldAvatar && strpos($oldAvatar['avatar'], 'uploads/avatars/') !== false) {
        $oldPath = __DIR__ . '/../' . ltrim($oldAvatar['avatar'], '/');
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }
    
    // Сохраняем новый
    $extension = str_replace('image/', '', $mimeType);
    if ($extension === 'jpeg') $extension = 'jpg';
    
    $fileName = 'avatar_' . $userId . '_' . time() . '.' . $extension;
    $filePath = $uploadDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        $avatarUrl = 'uploads/avatars/' . $fileName;
        $db->execute("UPDATE users SET avatar = ?, updated_at = NOW() WHERE id = ?", [$avatarUrl, $userId]);
        $_SESSION['user']['avatar'] = $avatarUrl;
        
        echo json_encode([
            'success' => true,
            'avatar_url' => $avatarUrl,
            'message' => 'Аватар загружен'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка сохранения файла']);
    }
}

// =====================================================
// ПОЛУЧИТЬ ДАННЫЕ ПРОФИЛЯ
// =====================================================
elseif ($action === 'get_profile') {
    $userData = $db->fetch(
        "SELECT id, username, email, avatar, level, created_at FROM users WHERE id = ?",
        [$userId]
    );
    
    if ($userData) {
        echo json_encode(['success' => true, 'profile' => $userData]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Пользователь не найден']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Unknown action: ' . $action]);
}
?>