<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) { 
    $file = $_FILES['photo'];
    $targetDir = __DIR__ . '/images/products/';
    $targetFile = $targetDir . 'test_' . time() . '.jpg';
    
    echo "<h3>Upload Result:</h3>";
    echo "<pre>";
    echo "Temporary file: " . $file['tmp_name'] . "\n";
    echo "File name: " . $file['name'] . "\n";
    echo "File size: " . $file['size'] . "\n";
    echo "File type: " . $file['type'] . "\n";
    echo "Error code: " . $file['error'] . "\n";
    echo "Destination path: " . $targetFile . "\n";
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        echo "\n File uploaded successfully: " . $targetFile;
        echo "\n<img src='/images/products/" . basename($targetFile) . "' style='max-width:300px;'>";
    } else {
        echo "\n Failed to upload the file!";
    }
    echo "</pre>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Test</title></head>
<body>
    <h2>Test loading photo</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="photo" accept="image/*" capture="environment">
        <button type="submit">upload</button>
    </form>
</body>
</html>