<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Информация о вашей базе данных</h2>";
echo "<p>Путь к БД: " . DB_PATH . "</p>";

// Получаем все таблицы
$tables = $db->fetchAll("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");

echo "<h3>Таблицы в базе данных:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Название таблицы</th><th>Количество записей</th><th>Структура</th></tr>";

foreach ($tables as $table) {
    $tableName = $table['name'];
    
    // Получаем количество записей
    $count = $db->fetchOne("SELECT COUNT(*) as cnt FROM \"$tableName\"");
    $countValue = $count ? $count['cnt'] : 0;
    
    echo "<tr>";
    echo "<td><strong>" . $tableName . "</strong></td>";
    echo "<td>" . $countValue . "</td>";
    echo "<td>";
    
    // Получаем структуру таблицы
    $columns = $db->fetchAll("PRAGMA table_info(\"$tableName\")");
    echo "<ul>";
    foreach ($columns as $col) {
        echo "<li>" . $col['name'] . " (" . $col['type'] . ")" . 
             ($col['pk'] ? " PRIMARY KEY" : "") . "</li>";
    }
    echo "</ul>";
    
    echo "</td>";
    echo "</tr>";
}
echo "</table>";

// Показываем первые 5 записей из каждой таблицы
echo "<h3>Примеры данных:</h3>";
foreach ($tables as $table) {
    $tableName = $table['name'];
    echo "<h4>Таблица: $tableName</h4>";
    
    $data = $db->fetchAll("SELECT * FROM \"$tableName\" LIMIT 5");
    if (empty($data)) {
        echo "<p>Нет данных</p>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        // Заголовки
        echo "<tr>";
        foreach (array_keys($data[0]) as $key) {
            echo "<th>" . $key . "</th>";
        }
        echo "</tr>";
        
        // Данные
        foreach ($data as $row) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
}
?>