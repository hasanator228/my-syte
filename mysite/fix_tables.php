<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>🔧 ИСПРАВЛЕНИЕ НАЗВАНИЙ ТАБЛИЦ</h2>";

// Получаем реальные названия таблиц
$tables = $db->fetchAll("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");

echo "<h3>Таблицы в БД:</h3>";
echo "<ul>";
foreach ($tables as $table) {
    $color = 'black';
    if ($table['name'] == 'Auditorii') $color = 'green';
    if ($table['name'] == 'oborud') $color = 'green';
    if ($table['name'] == 'place') $color = 'green';
    if ($table['name'] == 'spisanie') $color = 'green';
    
    echo "<li style='color: $color; font-weight: bold;'>" . $table['name'] . "</li>";
}
echo "</ul>";

echo "<p style='color: green; font-weight: bold;'>✅ Правильные названия таблиц выделены зеленым</p>";

// Исправляем файлы автоматически
echo "<h3>Исправление файлов:</h3>";

$files_to_fix = [
    '../includes/functions.php',
    '../admin/index.php',
    '../query.php',
    '../admin/auditorii.php'
];

foreach ($files_to_fix as $file) {
    $full_path = __DIR__ . '/' . $file;
    if (file_exists($full_path)) {
        $content = file_get_contents($full_path);
        
        // Заменяем неправильные названия на правильное
        $old_content = $content;
        $content = str_replace('Audiitorii', 'Auditorii', $content);
        $content = str_replace('Audiitori', 'Auditorii', $content);
        
        if ($old_content != $content) {
            file_put_contents($full_path, $content);
            echo "<p style='color: green;'>✅ Исправлен файл: $file</p>";
        } else {
            echo "<p style='color: orange;'>⏭️ Файл не требует исправлений: $file</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Файл не найден: $file</p>";
    }
}

echo "<h3>📋 Инструкция:</h3>";
echo "<ol>";
echo "<li>Закройте все вкладки с сайтом</li>";
echo "<li>Откройте новую вкладку и зайдите на <a href='test_db.php' target='_blank'>test_db.php</a></li>";
echo "<li>Если test_db.php работает, зайдите на главную страницу</li>";
echo "</ol>";
?>