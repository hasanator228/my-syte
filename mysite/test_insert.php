<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Тест вставки данных</h2>";

// Тестовые данные
$test_data = [
    'inventNom' => 'TEST-' . date('His'),
    'name' => 'Тестовое оборудование',
    'type' => 'Тест',
    'kolvo' => 1,
    'cena' => 1000,
    'godZakupa' => 2026
];

echo "<h3>Пытаемся вставить:</h3>";
echo "<pre>";
print_r($test_data);
echo "</pre>";

try {
    // Используем метод insert, который уже есть в классе
    $result = $db->insert('oborud', $test_data);
    
    if ($result) {
        echo "<p style='color:green'>✅ Данные успешно вставлены! ID: " . $result . "</p>";
        
        // Проверяем, появилась ли запись
        $check = $db->fetchOne("SELECT * FROM oborud WHERE inventNom = ?", [$test_data['inventNom']]);
        if ($check) {
            echo "<p style='color:green'>✅ Запись найдена в БД!</p>";
            echo "<pre>";
            print_r($check);
            echo "</pre>";
        } else {
            echo "<p style='color:red'>❌ Запись НЕ найдена в БД после вставки!</p>";
        }
    } else {
        echo "<p style='color:red'>❌ Ошибка вставки</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Ошибка: " . $e->getMessage() . "</p>";
}

// Проверяем общее количество записей
$count = $db->fetchOne("SELECT COUNT(*) as cnt FROM oborud");
echo "<p>Всего записей в oborud: " . $count['cnt'] . "</p>";

// Покажем последние 5 записей
echo "<h3>Последние 5 записей в oborud:</h3>";
$last = $db->fetchAll("SELECT * FROM oborud ORDER BY inventNom DESC LIMIT 5");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>inventNom</th><th>name</th><th>type</th><th>kolvo</th><th>cena</th><th>godZakupa</th></tr>";
foreach ($last as $row) {
    echo "<tr>";
    echo "<td>" . $row['inventNom'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['type'] . "</td>";
    echo "<td>" . $row['kolvo'] . "</td>";
    echo "<td>" . $row['cena'] . "</td>";
    echo "<td>" . $row['godZakupa'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>