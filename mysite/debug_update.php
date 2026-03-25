<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>🔍 ДЕТАЛЬНАЯ ОТЛАДКА МЕТОДА UPDATE()</h2>";

// Получаем последнюю запись для теста
$last = $db->fetchOne("SELECT * FROM Auditorii ORDER BY id DESC LIMIT 1");

if (!$last) {
    die("Нет записей в таблице Auditorii");
}

echo "<h3>Исходная запись (ID: {$last['id']}):</h3>";
echo "<pre>";
print_r($last);
echo "</pre>";

// Данные для обновления
$id = $last['id'];
$new_name = $last['name'] . " [UPD " . date('H:i:s') . "]";
$new_type = "Обновлено " . date('H:i:s');

$data = [
    'name' => $new_name,
    'Type' => $new_type
];

echo "<h3>Данные для обновления:</h3>";
echo "<pre>";
print_r($data);
echo "</pre>";

echo "<h3>WHERE условие: id = $id</h3>";

// ТЕСТ 1: Прямой SQL запрос
echo "<h4>ТЕСТ 1: Прямой SQL запрос (через PDO)</h4>";
try {
    $pdo = $db->getConnection();
    
    $sql = "UPDATE Auditorii SET name = :name, Type = :type WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    $params = [
        'name' => $new_name,
        'type' => $new_type,
        'id' => $id
    ];
    
    echo "SQL: " . $sql . "<br>";
    echo "Параметры: <pre>" . print_r($params, true) . "</pre>";
    
    $result = $stmt->execute($params);
    
    if ($result) {
        $rowCount = $stmt->rowCount();
        echo "<p style='color:green'>✅ Прямой SQL выполнен, затронуто строк: $rowCount</p>";
    } else {
        $error = $stmt->errorInfo();
        echo "<p style='color:red'>❌ Ошибка: " . $error[2] . "</p>";
    }
    
    // Проверяем результат
    $check = $pdo->prepare("SELECT * FROM Auditorii WHERE id = ?");
    $check->execute([$id]);
    $updated = $check->fetch(PDO::FETCH_ASSOC);
    
    echo "<p>После прямого SQL:</p>";
    echo "<pre>";
    print_r($updated);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Исключение: " . $e->getMessage() . "</p>";
}

// ТЕСТ 2: Метод update() с разными вариантами параметров
echo "<h4>ТЕСТ 2: Метод update() с разными вариантами</h4>";

// Вариант А: с WHERE параметром как массив
try {
    echo "<h5>Вариант А: whereParams = [$id]</h5>";
    $result = $db->update('Auditorii', $data, "id = ?", [$id]);
    echo "Результат: " . ($result === false ? 'false' : $result) . "<br>";
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "<br>";
}

// Вариант Б: с WHERE параметром как ассоциативный массив
try {
    echo "<h5>Вариант Б: whereParams = [':id' => $id]</h5>";
    $result = $db->update('Auditorii', $data, "id = :id", [':id' => $id]);
    echo "Результат: " . ($result === false ? 'false' : $result) . "<br>";
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "<br>";
}

// ТЕСТ 3: Проверка структуры таблицы
echo "<h4>ТЕСТ 3: Информация о таблице Auditorii</h4>";
try {
    $columns = $pdo->query("PRAGMA table_info(Auditorii)")->fetchAll(PDO::FETCH_ASSOC);
    echo "Структура таблицы:<br>";
    echo "<table border='1'>";
    echo "<tr><th>cid</th><th>name</th><th>type</th><th>notnull</th><th>dflt_value</th><th>pk</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['cid'] . "</td>";
        echo "<td>" . $col['name'] . "</td>";
        echo "<td>" . $col['type'] . "</td>";
        echo "<td>" . $col['notnull'] . "</td>";
        echo "<td>" . $col['dflt_value'] . "</td>";
        echo "<td>" . $col['pk'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Проверяем, есть ли триггеры
    $triggers = $pdo->query("SELECT name FROM sqlite_master WHERE type='trigger' AND tbl_name='Auditorii'")->fetchAll();
    if ($triggers) {
        echo "<p>Найдены триггеры:</p>";
        print_r($triggers);
    } else {
        echo "<p>Нет триггеров на таблице Auditorii</p>";
    }
    
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "<br>";
}

// ТЕСТ 4: Прямой запрос к БД без класса Database
echo "<h4>ТЕСТ 4: Прямой запрос к БД (новое подключение)</h4>";
try {
    $test_pdo = new PDO('sqlite:' . DB_PATH);
    $test_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "UPDATE Auditorii SET name = 'ТЕСТ-ПРЯМОЙ-" . date('His') . "' WHERE id = $id";
    $count = $test_pdo->exec($sql);
    
    echo "Прямой exec() вернул: $count<br>";
    
    // Проверяем
    $check = $test_pdo->query("SELECT * FROM Auditorii WHERE id = $id")->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($check);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "<br>";
}

// Показываем содержимое лога ошибок
echo "<h3>Последние записи в логе ошибок PHP:</h3>";
$logFile = 'C:\xampp\php\logs\php_error_log';
if (file_exists($logFile)) {
    $logs = file($logFile);
    $lastLogs = array_slice($logs, -20);
    echo "<pre style='background: #f0f0f0; padding: 10px; max-height: 300px; overflow: auto;'>";
    foreach ($lastLogs as $log) {
        if (strpos($log, 'SQL Update') !== false || strpos($log, 'Update affected') !== false) {
            echo "<span style='color:blue'>$log</span>";
        } else {
            echo $log;
        }
    }
    echo "</pre>";
} else {
    echo "Файл лога не найден: $logFile<br>";
}
?>