<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Тест метода insert() для таблицы Auditorii</h2>";

$test_name = 'ТЕСТ-' . date('YmdHis');
$test_data = [
    'name' => $test_name,
    'Type' => 'Тестовый тип аудитории'
];

echo "<h3>Данные для вставки:</h3>";
echo "<pre>";
print_r($test_data);
echo "</pre>";

try {
    // Проверяем соединение
    echo "<p>Используется БД: " . DB_PATH . "</p>";
    
    $result = $db->insert('Auditorii', $test_data);
    
    if ($result) {
        echo "<p style='color:green'>✅ Метод insert вернул ID: " . $result . "</p>";
        
        // Проверяем, что запись действительно вставилась
        $check = $db->fetchOne("SELECT * FROM Auditorii WHERE id = ?", [$result]);
        if ($check) {
            echo "<p style='color:green'>✅ Запись найдена в БД!</p>";
            echo "<pre>";
            print_r($check);
            echo "</pre>";
        } else {
            echo "<p style='color:red'>❌ Запись НЕ найдена в БД после вставки!</p>";
        }
    } else {
        echo "<p style='color:red'>❌ Метод insert вернул false</p>";
    }
    
    // Показываем последние записи
    $last = $db->fetchAll("SELECT * FROM Auditorii ORDER BY id DESC LIMIT 5");
    echo "<h3>Последние 5 записей:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Название</th><th>Тип</th></tr>";
    foreach ($last as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Ошибка: " . $e->getMessage() . "</p>";
    echo "<p>Тип ошибки: " . get_class($e) . "</p>";
}
?>