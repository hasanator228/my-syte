<?php
echo "<h2>Проверка прав доступа к БД</h2>";

$db_path = 'C:\xampp\htdocs\inventarization\inventory.db';
echo "Путь к БД: " . $db_path . "<br>";

// Проверяем существует ли файл
if (file_exists($db_path)) {
    echo "✅ Файл БД существует<br>";
    
    // Проверяем права на запись
    if (is_writable($db_path)) {
        echo "✅ Файл доступен для записи<br>";
    } else {
        echo "❌ Файл НЕ доступен для записи! Нужно дать права<br>";
    }
    
    // Показываем владельца и права (для Windows это не всегда точно)
    echo "Права файла: " . substr(sprintf('%o', fileperms($db_path)), -4) . "<br>";
    
} else {
    echo "❌ Файл БД НЕ НАЙДЕН!<br>";
}

// Проверяем папку
$dir = dirname($db_path);
if (is_writable($dir)) {
    echo "✅ Папка доступна для записи<br>";
} else {
    echo "❌ Папка НЕ доступна для записи!<br>";
}

// Тест записи
try {
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Создаем тестовую таблицу (если нет)
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_permissions (id INTEGER PRIMARY KEY, test TEXT)");
    echo "✅ Могу создавать таблицы<br>";
    
    // Вставляем тестовую запись
    $stmt = $pdo->prepare("INSERT INTO test_permissions (test) VALUES (?)");
    $result = $stmt->execute(['тест ' . date('H:i:s')]);
    
    if ($result) {
        echo "✅ Могу вставлять записи<br>";
        
        // Проверяем, что запись сохранилась
        $count = $pdo->query("SELECT COUNT(*) FROM test_permissions")->fetchColumn();
        echo "✅ В тестовой таблице $count записей<br>";
        
    } else {
        echo "❌ НЕ МОГУ вставлять записи!<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Ошибка PDO: " . $e->getMessage() . "<br>";
}
?>