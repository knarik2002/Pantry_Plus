<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Content-Type: application/json; charset=utf-8');

require_once '../config.php';
require_once '../User.php';

$user = new User();
$sessionToken = $_POST['token'] ?? '';

$auth = $user->validateSession($sessionToken);
if (!$auth['success']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    $error = $_FILES['photo']['error'] ?? 'No file';
    echo json_encode(['success' => false, 'message' => 'Upload error: ' . $error]);
    exit;
}

$file = $_FILES['photo'];
$productName = $_POST['product_name'] ?? 'product';


error_log("Uploading photo for: $productName, file: " . $file['name']);


$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($extension, $allowedExtensions)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type: ' . $extension]);
    exit;
}

if ($file['size'] > 10 * 1024 * 1024) { 
    echo json_encode(['success' => false, 'message' => 'File too large: ' . $file['size']]);
    exit;
}

$safeName = preg_replace('/[^a-zA-Zа-яА-Я0-9_-]/u', '_', $productName);
$safeName = mb_strtolower(trim($safeName));
$fileName = $safeName . '.' . $extension;


$uploadDir = dirname(__DIR__) . '/images/products/';

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        echo json_encode(['success' => false, 'message' => 'Failed to create directory: ' . $uploadDir]);
        exit;
    }
}

$filePath = $uploadDir . $fileName;

error_log("Saving to: $filePath");


if (file_exists($filePath)) {
    unlink($filePath);
}

if (move_uploaded_file($file['tmp_name'], $filePath)) {
    error_log("File saved successfully: $filePath");
    echo json_encode([
        'success' => true,
        'path' => 'images/products/' . $fileName,
        'full_path' => $filePath,
        'message' => 'Photo uploaded'
    ]);
} else {
    error_log("Failed to move file to: $filePath");
    echo json_encode(['success' => false, 'message' => 'Failed to save file. Check permissions.']);
}
?>