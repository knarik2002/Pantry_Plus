<?php
session_start();

$input = json_decode(file_get_contents('php://input'), true);
$lang = $input['lang'] ?? 'ru';

if (in_array($lang, ['ru', 'en', 'ka'])) {
    $_SESSION['lang'] = $lang;
    setcookie('pantryplus_lang', $lang, time() + (86400 * 30), '/');
}

echo json_encode(['success' => true, 'lang' => $lang]);
?>