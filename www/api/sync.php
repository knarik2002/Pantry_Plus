<?php
require_once '../config.php';
require_once '../Database.php';
require_once '../User.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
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
    jsonResponse(['success' => false, 'message' => '']);
}

$userId = $auth['user']['id'];
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'pull';

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? 'push';
    
    if ($action === 'push') {
        syncPush($userId, $input['data'] ?? []);
    } elseif ($action === 'full') {
        fullSync($userId, $input['data'] ?? []);
    } else {
        jsonResponse(['success' => false, 'message' => 'Unknown action']);
    }
} else {
    syncPull($userId, $_GET['last_sync'] ?? null);
}

function syncPull($userId, $lastSync = null) {
    global $db;
    
    $timestamp = date('Y-m-d H:i:s');
    $data = [
        'products' => [],
        'shopping' => [],
        'favorites' => [],
        'sync_time' => $timestamp
    ];
    
    $productSql = "SELECT * FROM user_products WHERE user_id = ?";
    $params = [$userId];
    
    if ($lastSync) {
        $productSql .= " AND updated_at > ?";
        $params[] = $lastSync;
    }
    
    $data['products'] = $db->fetchAll($productSql, $params);
    

    $shoppingSql = "SELECT * FROM shopping_list WHERE user_id = ?";
    $params = [$userId];
    
    if ($lastSync) {
        $shoppingSql .= " AND added_date > ?";
        $params[] = $lastSync;
    }
    
    $data['shopping'] = $db->fetchAll($shoppingSql, $params);
    

    $favSql = "SELECT fr.*, r.name_ru as recipe_name 
               FROM favorite_recipes fr
               JOIN recipes r ON fr.recipe_id = r.id
               WHERE fr.user_id = ?";
    $params = [$userId];
    
    if ($lastSync) {
        $favSql .= " AND fr.added_date > ?";
        $params[] = $lastSync;
    }
    
    $data['favorites'] = $db->fetchAll($favSql, $params);
    
    $data['stats'] = [
        'products_count' => $db->count('user_products', 'user_id = ?', [$userId]),
        'shopping_count' => $db->count('shopping_list', 'user_id = ? AND checked = 0', [$userId]),
        'favorites_count' => $db->count('favorite_recipes', 'user_id = ?', [$userId])
    ];
    
    $hasChanges = !empty($data['products']) || !empty($data['shopping']) || !empty($data['favorites']);
    
    jsonResponse([
        'success' => true,
        'data' => $data,
        'has_changes' => $hasChanges,
        'sync_time' => $timestamp
    ]);
}

function syncPush($userId, $localData) {
    global $db;
    
    $db->beginTransaction();
    
    try {
        $changes = ['products' => [], 'shopping' => [], 'favorites' => []];
        if (!empty($localData['products'])) {
            foreach ($localData['products'] as $product) {
                if (!empty($product['deleted'])) {
                    $db->execute("DELETE FROM user_products WHERE id = ? AND user_id = ?", [$product['id'], $userId]);
                    $changes['products'][] = ['id' => $product['id'], 'action' => 'deleted'];
                } elseif (!empty($product['id'])) {
                    $db->execute("
                        UPDATE user_products 
                        SET product_name = ?, category_id = ?, quantity = ?, expiry_date = ?, updated_at = NOW()
                        WHERE id = ? AND user_id = ?
                    ", [$product['product_name'], $product['category_id'], $product['quantity'], $product['expiry_date'], $product['id'], $userId]);
                    $changes['products'][] = ['id' => $product['id'], 'action' => 'updated'];
                } else {
                    $db->execute("
                        INSERT INTO user_products (user_id, product_name, category_id, quantity, expiry_date)
                        VALUES (?, ?, ?, ?, ?)
                    ", [$userId, $product['product_name'], $product['category_id'], $product['quantity'], $product['expiry_date']]);
                    $changes['products'][] = ['id' => $db->lastInsertId(), 'action' => 'created'];
                }
            }
        }
        
        if (!empty($localData['shopping'])) {
            foreach ($localData['shopping'] as $item) {
                if (!empty($item['deleted'])) {
                    $db->execute("DELETE FROM shopping_list WHERE id = ? AND user_id = ?", [$item['id'], $userId]);
                    $changes['shopping'][] = ['id' => $item['id'], 'action' => 'deleted'];
                } elseif (!empty($item['id'])) {
                    $db->execute("
                        UPDATE shopping_list 
                        SET item_name = ?, quantity = ?, checked = ?
                        WHERE id = ? AND user_id = ?
                    ", [$item['item_name'], $item['quantity'], $item['checked'] ? 1 : 0, $item['id'], $userId]);
                    $changes['shopping'][] = ['id' => $item['id'], 'action' => 'updated'];
                } else {
                    $db->execute("
                        INSERT INTO shopping_list (user_id, item_name, quantity, checked)
                        VALUES (?, ?, ?, ?)
                    ", [$userId, $item['item_name'], $item['quantity'], $item['checked'] ? 1 : 0]);
                    $changes['shopping'][] = ['id' => $db->lastInsertId(), 'action' => 'created'];
                }
            }
        }
        
        $db->commit();
        
        jsonResponse([
            'success' => true,
            'changes' => $changes,
            'message' => 'Данные синхронизированы'
        ]);
        
    } catch (Exception $e) {
        $db->rollback();
        jsonResponse(['success' => false, 'message' => 'Synchronization error:' . $e->getMessage()]);
    }
}

function fullSync($userId, $localData) {
    global $db;
    
    $db->beginTransaction();
    
    try {
        $db->execute("DELETE FROM user_products WHERE user_id = ?", [$userId]);
        $db->execute("DELETE FROM shopping_list WHERE user_id = ?", [$userId]);

        if (!empty($localData['products'])) {
            $stmt = $db->prepare("
                INSERT INTO user_products (id, user_id, product_name, category_id, quantity, expiry_date, added_date)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($localData['products'] as $p) {
                $stmt->execute([
                    $p['id'], $userId, $p['product_name'], $p['category_id'],
                    $p['quantity'], $p['expiry_date'], $p['added_date'] ?? date('Y-m-d H:i:s')
                ]);
            }
        }
        if (!empty($localData['shopping'])) {
            $stmt = $db->prepare("
                INSERT INTO shopping_list (id, user_id, item_name, quantity, checked, added_date)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($localData['shopping'] as $item) {
                $stmt->execute([
                    $item['id'], $userId, $item['item_name'], $item['quantity'],
                    $item['checked'] ? 1 : 0, $item['added_date'] ?? date('Y-m-d H:i:s')
                ]);
            }
        }
        
        $db->commit();
        syncPull($userId);
        
    } catch (Exception $e) {
        $db->rollback();
        jsonResponse(['success' => false, 'message' => 'Full synchronization error: ' . $e->getMessage()]);
    }
}
?>