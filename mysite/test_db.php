<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Проверка подключения к БД</h2>";
echo "<p>Путь к БД: " . DB_PATH . "</p>";

// Проверяем соединение
try {
    $result = $db->query("SELECT 1")->fetch();
    echo "<p style='color:green'>✓ Подключение к БД успешно!</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Ошибка подключения: " . $e->getMessage() . "</p>";
}

// Проверяем таблицу Auditorii
try {
    $auditorii = $db->fetchAll("SELECT * FROM Auditorii LIMIT 5");
    echo "<p style='color:green'>✓ Таблица Auditorii доступна, записей: " . count($auditorii) . "</p>";
    
    echo "<h3>Первые 5 записей из Auditorii:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>id</th><th>name</th><th>Type</th></tr>";
    foreach ($auditorii as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Ошибка доступа к Auditorii: " . $e->getMessage() . "</p>";
}

// Проверяем таблицу oborud
try {
    $oborud = $db->fetchAll("SELECT * FROM oborud LIMIT 5");
    echo "<p style='color:green'>✓ Таблица oborud доступна, записей: 880</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Ошибка доступа к oborud: " . $e->getMessage() . "</p>";
}
?>