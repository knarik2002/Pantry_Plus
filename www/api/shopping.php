<?php
require_once '../config.php';
require_once '../Database.php';
require_once '../User.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$user = new User();
$db = Database::getInstance();

$headers = getallheaders();
$sessionToken = $headers['Authorization'] ?? $_GET['token'] ?? '';
$sessionToken = str_replace('Bearer ', '', $sessionToken);

$auth = $user->validateSession($sessionToken);
if (!$auth['success']) {
    http_response_code(401);
    jsonResponse(['success' => false, 'message' => 'Не авторизован']);
}

$userId = $auth['user']['id'];
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        getShoppingList($userId);
        break;
    case 'POST':
        if ($action === 'add_from_recipe') {
            addFromRecipe($userId);
        } else {
            addItem($userId);
        }
        break;
    case 'PUT':
        updateItem($userId);
        break;
    case 'DELETE':
        deleteItem($userId);
        break;
    default:
        http_response_code(405);
        jsonResponse(['success' => false, 'message' => 'Метод не поддерживается']);
}

function getShoppingList($userId) {
    global $db;
    
    $showChecked = $_GET['show_checked'] ?? false;
    
    $sql = "SELECT * FROM shopping_list WHERE user_id = ?";
    if (!$showChecked) {
        $sql .= " AND checked = 0";
    }
    $sql .= " ORDER BY checked ASC, added_date DESC";
    
    $items = $db->fetchAll($sql, [$userId]);
    
    $checkedCount = 0;
    foreach ($items as $item) {
        if ($item['checked']) $checkedCount++;
    }
    
    jsonResponse([
        'success' => true,
        'items' => $items,
        'total' => count($items),
        'checked_count' => $checkedCount,
        'pending_count' => count($items) - $checkedCount
    ]);
}

function addItem($userId) {
    global $db;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['item_name'])) {
        jsonResponse(['success' => false, 'message' => 'Название товара обязательно']);
    }
    
    // Проверка на дубликат
    $exists = $db->fetch(
        "SELECT id FROM shopping_list WHERE user_id = ? AND item_name = ? AND checked = 0",
        [$userId, $input['item_name']]
    );
    
    if ($exists) {
        jsonResponse(['success' => false, 'message' => 'Товар уже в списке']);
    }
    
    $stmt = $db->prepare("
        INSERT INTO shopping_list (user_id, item_name, quantity) 
        VALUES (?, ?, ?)
    ");
    
    if ($stmt->execute([$userId, clean($input['item_name']), $input['quantity'] ?? '1 шт'])) {
        jsonResponse([
            'success' => true,
            'item_id' => $db->lastInsertId(),
            'message' => 'Товар добавлен'
        ]);
    }
    
    jsonResponse(['success' => false, 'message' => 'Ошибка добавления']);
}

function addFromRecipe($userId) {
    global $db;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $ingredients = $input['ingredients'] ?? [];
    
    if (empty($ingredients)) {
        jsonResponse(['success' => false, 'message' => 'Нет ингредиентов для добавления']);
    }
    
    $added = 0;
    $stmt = $db->prepare("
        INSERT INTO shopping_list (user_id, item_name, quantity) 
        SELECT ?, ?, 'по рецепту'
        WHERE NOT EXISTS (
            SELECT 1 FROM shopping_list 
            WHERE user_id = ? AND item_name = ? AND checked = 0
        )
    ");
    
    foreach ($ingredients as $ing) {
        if ($stmt->execute([$userId, $ing, $userId, $ing])) {
            $added++;
        }
    }
    
    jsonResponse([
        'success' => true,
        'added' => $added,
        'message' => "Добавлено товаров: $added"
    ]);
}

function updateItem($userId) {
    global $db;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $itemId = $input['id'] ?? 0;
    
    if (!$itemId) {
        jsonResponse(['success' => false, 'message' => 'ID товара обязателен']);
    }
    
    $item = $db->fetch("SELECT id FROM shopping_list WHERE id = ? AND user_id = ?", [$itemId, $userId]);
    if (!$item) {
        jsonResponse(['success' => false, 'message' => 'Товар не найден']);
    }
    
    $updates = [];
    $values = [];
    
    if (isset($input['item_name'])) {
        $updates[] = "item_name = ?";
        $values[] = clean($input['item_name']);
    }
    if (isset($input['quantity'])) {
        $updates[] = "quantity = ?";
        $values[] = $input['quantity'];
    }
    if (isset($input['checked'])) {
        $updates[] = "checked = ?";
        $values[] = $input['checked'] ? 1 : 0;
    }
    
    if (!empty($updates)) {
        $values[] = $itemId;
        $values[] = $userId;
        $sql = "UPDATE shopping_list SET " . implode(', ', $updates) . " WHERE id = ? AND user_id = ?";
        $db->execute($sql, $values);
    }
    
    jsonResponse(['success' => true, 'message' => 'Обновлено']);
}

function deleteItem($userId) {
    global $db;
    
    $itemId = $_GET['id'] ?? 0;
    $clearChecked = $_GET['clear_checked'] ?? false;
    
    if ($clearChecked) {
        $db->execute("DELETE FROM shopping_list WHERE user_id = ? AND checked = 1", [$userId]);
        jsonResponse(['success' => true, 'message' => 'Купленные товары удалены']);
    }
    
    if (!$itemId) {
        jsonResponse(['success' => false, 'message' => 'ID товара обязателен']);
    }
    
    if ($db->execute("DELETE FROM shopping_list WHERE id = ? AND user_id = ?", [$itemId, $userId])) {
        jsonResponse(['success' => true, 'message' => 'Товар удален']);
    }
    
    jsonResponse(['success' => false, 'message' => 'Ошибка удаления']);
}
?>