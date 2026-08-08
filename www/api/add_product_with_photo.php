<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');

require_once '../config.php';
require_once '../Database.php';
require_once '../User.php';

$sessionToken = $_POST['token'] ?? '';
$user = new User();
$auth = $user->validateSession($sessionToken);

if (!$auth['success']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $auth['user']['id'];
$db = Database::getInstance();

$productName = $_POST['product_name'] ?? '';
$categoryId = $_POST['category_id'] ?: null;
$quantity = $_POST['quantity'] ?? '1 шт';
$expiryDate = $_POST['expiry_date'] ?? date('Y-m-d', strtotime('+7 days'));

if (empty($productName)) {
    echo json_encode(['success' => false, 'message' => 'Title required']);
    exit;
}

$photoPath = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['photo'];
    $uploadDir = __DIR__ . '/../images/products/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $safeName = preg_replace('/[^a-zA-Zа-яА-Я0-9_-]/u', '_', $productName);
    $safeName = mb_strtolower(trim($safeName));
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) ?: 'jpg';
    $fileName = $safeName . '.' . $extension;
    $filePath = $uploadDir . $fileName;
    
    if (file_exists($filePath)) {
        unlink($filePath);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        $photoPath = 'images/products/' . $fileName;
    }
}


$icon = '🥫';
if (!empty($categoryId)) {
    $cat = $db->fetch("SELECT icon FROM product_categories WHERE id = ?", [$categoryId]);
    if ($cat && !empty($cat['icon'])) {
        $icon = $cat['icon'];
    }
}

if ($photoPath) {
    $icon = $photoPath; 
}


$sql = "INSERT INTO user_products (user_id, product_name, category_id, quantity, expiry_date, icon) 
        VALUES (?, ?, ?, ?, ?, ?)";

if ($db->execute($sql, [$userId, $productName, $categoryId, $quantity, $expiryDate, $icon])) {
    $productId = $db->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added',
        'product_id' => $productId,
        'photo_path' => $photoPath
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Save error']);
}
?>