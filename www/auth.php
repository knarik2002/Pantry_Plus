<?php
require_once 'config.php';
require_once 'User.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$user = new User();
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        $result = $user->register(
            $input['username'] ?? '',
            $input['email'] ?? '',
            $input['password'] ?? ''
        );
        break;
        
    case 'login':
        $result = $user->login(
            $input['email'] ?? '',
            $input['password'] ?? ''
        );
        break;
        
    case 'logout':
        $result = $user->logout($input['session_token'] ?? '');
        break;
        
    case 'validate':
        $result = $user->validateSession($input['session_token'] ?? '');
        break;
        
    case 'update_profile':
        $auth = $user->validateSession();
        if (!$auth['success']) {
            $result = ['success' => false, 'message' => 'Not authorized'];
        } else {
            $result = $user->updateProfile($auth['user']['id'], $input['data'] ?? []);
        }
        break;
        
    case 'change_password':
        $auth = $user->validateSession();
        if (!$auth['success']) {
            $result = ['success' => false, 'message' => 'Not authorized'];
        } else {
            $result = $user->changePassword(
                $auth['user']['id'],
                $input['old_password'] ?? '',
                $input['new_password'] ?? ''
            );
        }
        break;
        
    default:
        $result = ['success' => false, 'message' => 'Unknown action'];
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>