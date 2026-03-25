<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Включаем отображение всех ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Отладка добавления в Auditorii</h2>";
echo "<p>Путь к БД: " . DB_PATH . "</p>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_add'])) {
    echo "<h3>Получены POST данные:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $data = [
        'name' => $_POST['name'],
        'Type' => $_POST['type']
    ];
    
    echo "<h3>Подготовленные данные для вставки:</h3>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    
    try {
        // Способ 1: Через метод insert
        echo "<h4>Способ 1: Через метод insert()</h4>";
        $result1 = $db->insert('Auditorii', $data);
        echo "Результат insert(): " . ($result1 ? "ID: $result1" : "false") . "<br>";
        
        // Способ 2: Прямой SQL запрос через PDO
        echo "<h4>Способ 2: Прямой SQL запрос</h4>";
        $pdo = $db->getConnection();
        
        $sql = "INSERT INTO Auditorii (name, Type) VALUES (:name, :type)";
        echo "<p>SQL: " . $sql . "</p>";
        
        $stmt = $pdo->prepare($sql);
        $result2 = $stmt->execute([
            'name' => $_POST['name'] . ' (прямой)',
            'type' => $_POST['type']
        ]);
        
        if ($result2) {
            $lastId = $pdo->lastInsertId();
            echo "<p style='color:green'>✅ Прямой SQL успех! Last Insert ID: " . $lastId . "</p>";
            
            // Проверяем, что запись появилась
            $check = $pdo->prepare("SELECT * FROM Auditorii WHERE id = ?");
            $check->execute([$lastId]);
            $row = $check->fetch(PDO::FETCH_ASSOC);
            
            if ($row) {
                echo "<p style='color:green'>✅ Запись найдена в БД!</p>";
                echo "<pre>";
                print_r($row);
                echo "</pre>";
            } else {
                echo "<p style='color:red'>❌ Запись НЕ найдена в БД!</p>";
            }
        } else {
            $error = $stmt->errorInfo();
            echo "<p style='color:red'>❌ Ошибка SQL: " . $error[2] . "</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color:red'>❌ Исключение: " . $e->getMessage() . "</p>";
        echo "<p>Тип исключения: " . get_class($e) . "</p>";
    }
}

// Форма для теста
?>
<form method="POST" style="border: 2px solid blue; padding: 20px; margin: 20px;">
    <h3>Тестовая форма добавления аудитории</h3>
    
    <div style="margin-bottom: 10px;">
        <label>Название аудитории:</label>
        <input type="text" name="name" value="Тест-<?= date('His') ?>" required>
    </div>
    
    <div style="margin-bottom: 10px;">
        <label>Тип аудитории:</label>
        <input type="text" name="type" value="Тестовый тип">
    </div>
    
    <button type="submit" name="test_add" value="1">Тест добавления</button>
</form>

<?php
// Показываем последние записи
echo "<h3>Последние записи в Auditorii:</h3>";
try {
    $last = $db->fetchAll("SELECT * FROM Auditorii ORDER BY id DESC LIMIT 10");
    if ($last) {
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
    } else {
        echo "<p>Нет записей</p>";
    }
} catch (Exception $e) {
    echo "<p>Ошибка получения записей: " . $e->getMessage() . "</p>";
}
?>