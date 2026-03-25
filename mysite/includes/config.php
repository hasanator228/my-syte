<?php
// Настройки приложения
define('DB_PATH', __DIR__ . '/../inventory.db');
define('SITE_NAME', 'Инвентаризация колледжа');
define('SITE_NAME_EN', 'College Inventory');

// Сессия
session_start();

// Текущий язык
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'ru';
}

// Переключение языка
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ru', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// Загрузка языкового файла
$lang_file = __DIR__ . '/../langs/' . $_SESSION['lang'] . '.php';
if (file_exists($lang_file)) {
    $lang = include $lang_file;
} else {
    $lang = include __DIR__ . '/../langs/ru.php';
}
?>