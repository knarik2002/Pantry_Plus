<?php
header('Content-Type: application/json');

$imagesDir = '../images/products/';
$images = [];

if (is_dir($imagesDir)) {
    $files = scandir($imagesDir);
    
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $fullPath = $imagesDir . $file;
        if (!is_file($fullPath)) continue;
        
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) continue;
        
        $name = pathinfo($file, PATHINFO_FILENAME);
        $images[] = [
            'filename' => $file,
            'name' => str_replace('_', ' ', $name),
            'path' => 'images/products/' . $file
        ];
    }
}

echo json_encode(['success' => true, 'images' => $images], JSON_UNESCAPED_UNICODE);
?>