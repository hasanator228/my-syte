<?php
echo "<h2>🔧 Прямой тест работы с таблицей Auditorii</h2>";

$db_path = 'C:\xampp\htdocs\inventarization\inventory.db';
echo "Путь к БД: " . $db_path . "<br>";

try {
    // Прямое подключение к SQLite
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Подключение к БД успешно!<br>";
    
    // Проверяем таблицу Auditorii
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='Auditorii'");
    if ($tables->fetch()) {
        echo "✅ Таблица Auditorii существует<br>";
    } else {
        echo "❌ Таблица Auditorii НЕ существует!<br>";
    }
    
    // ТЕСТ 1: Вставка записи в Auditorii
    echo "<h3>Тест 1: Вставка записи в Auditorii</h3>";
    
    $test_name = 'Тестовая аудитория ' . date('His');
    $insert_sql = "INSERT INTO Auditorii (name, Type) VALUES (:name, :type)";
    
    $stmt = $pdo->prepare($insert_sql);
    $insert_data = [
        'name' => $test_name,
        'type' => 'Тестовый тип'
    ];
    
    if ($stmt->execute($insert_data)) {
        echo "✅ Запись успешно вставлена! Название: " . $test_name . "<br>";
        
        // Получаем ID последней вставки
        $last_id = $pdo->lastInsertId();
        echo "ID новой записи: " . $last_id . "<br>";
        
        // Проверяем, что запись появилась
        $check = $pdo->prepare("SELECT * FROM Auditorii WHERE id = ?");
        $check->execute([$last_id]);
        $row = $check->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            echo "✅ Запись найдена в БД!<br>";
            echo "<pre>";
            print_r($row);
            echo "</pre>";
        } else {
            echo "❌ Запись НЕ найдена в БД после вставки!<br>";
        }
    } else {
        echo "❌ Ошибка при вставке<br>";
    }
    
    // ТЕСТ 2: Обновление записи в Auditorii
    echo "<h3>Тест 2: Обновление записи в Auditorii</h3>";
    
    // Берем последнюю запись для теста
    $last_record = $pdo->query("SELECT * FROM Auditorii ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    
    if ($last_record) {
        echo "Берем запись с ID: " . $last_record['id'] . "<br>";
        
        $update_sql = "UPDATE Auditorii SET name = :name, Type = :type WHERE id = :id";
        $update_stmt = $pdo->prepare($update_sql);
        $new_name = $last_record['name'] . " (обновлено " . date('H:i:s') . ")";
        $new_type = "Обновленный тип";
        
        if ($update_stmt->execute([
            'name' => $new_name,
            'type' => $new_type,
            'id' => $last_record['id']
        ])) {
            echo "✅ Запись обновлена!<br>";
            
            // Проверяем обновление
            $check = $pdo->prepare("SELECT * FROM Auditorii WHERE id = ?");
            $check->execute([$last_record['id']]);
            $updated = $check->fetch(PDO::FETCH_ASSOC);
            
            echo "Новое название: " . $updated['name'] . "<br>";
            echo "Новый тип: " . $updated['Type'] . "<br>";
        } else {
            echo "❌ Ошибка при обновлении<br>";
        }
    } else {
        echo "❌ Нет записей для теста обновления<br>";
    }
    
    // ТЕСТ 3: Показываем все записи
    echo "<h3>Тест 3: Все записи в Auditorii</h3>";
    
    $all = $pdo->query("SELECT * FROM Auditorii ORDER BY id DESC LIMIT 10");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Название</th><th>Тип</th></tr>";
    while ($row = $all->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Информация о файле БД
    echo "<h3>Информация о файле БД</h3>";
    if (file_exists($db_path)) {
        echo "Размер файла: " . filesize($db_path) . " байт<br>";
        echo "Последнее изменение: " . date("Y-m-d H:i:s", filemtime($db_path)) . "<br>";
        echo "Права доступа: " . substr(sprintf('%o', fileperms($db_path)), -4) . "<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ ОШИБКА: " . $e->getMessage() . "<br>";
}
?>