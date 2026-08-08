<?php
require_once 'config.php';
require_once 'Database.php';

header('Content-Type: application/json');

$db = Database::getInstance();
$lang = $_GET['lang'] ?? 'ru';
$nameField = "name_" . $lang;

$sql = "
    SELECT id, {$nameField} as name, icon, parent_id, sort_order
    FROM product_categories 
    WHERE parent_id IS NULL
    ORDER BY sort_order
";

$categories = $db->fetchAll($sql);

foreach ($categories as &$cat) {
    $subSql = "
        SELECT id, {$nameField} as name, icon
        FROM product_categories 
        WHERE parent_id = ?
        ORDER BY sort_order
    ";
    $cat['subcategories'] = $db->fetchAll($subSql, [$cat['id']]);
}

echo json_encode([
    'success' => true,
    'categories' => $categories,
    'lang' => $lang
], JSON_UNESCAPED_UNICODE);
?>