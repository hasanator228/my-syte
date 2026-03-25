<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Тест метода update() для таблицы Auditorii</h2>";

// Берем последнюю запись для теста
$last = $db->fetchOne("SELECT * FROM Auditorii ORDER BY id DESC LIMIT 1");

if ($last) {
    echo "<h3>Исходная запись:</h3>";
    echo "<pre>";
    print_r($last);
    echo "</pre>";
    
    $original_id = $last['id'];
    $new_name = $last['name'] . " (UPD " . date('H:i:s') . ")";
    $new_type = "Обновлено " . date('H:i:s');
    
    $update_data = [
        'name' => $new_name,
        'Type' => $new_type
    ];
    
    echo "<h3>Обновляем:</h3>";
    echo "<p>Новое название: " . $new_name . "</p>";
    echo "<p>Новый тип: " . $new_type . "</p>";
    
    try {
        $result = $db->update('Auditorii', $update_data, "id = ?", [$original_id]);
        
        if ($result !== false) {
            echo "<p style='color:green'>✅ Метод update вернул: " . $result . " (обновлено записей)</p>";
            
            // Проверяем обновление
            $check = $db->fetchOne("SELECT * FROM Auditorii WHERE id = ?", [$original_id]);
            echo "<h3>Запись после обновления:</h3>";
            echo "<pre>";
            print_r($check);
            echo "</pre>";
            
            if ($check['name'] == $new_name && $check['Type'] == $new_type) {
                echo "<p style='color:green'>✅ Обновление подтверждено!</p>";
            } else {
                echo "<p style='color:red'>❌ Данные не изменились!</p>";
            }
        } else {
            echo "<p style='color:red'>❌ Метод update вернул false</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color:red'>❌ Ошибка: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color:red'>❌ Нет записей в таблице Auditorii</p>";
    
    // Попробуем создать тестовую запись
    try {
        $test_data = [
            'name' => 'Тестовая аудитория',
            'Type' => 'Тест'
        ];
        $new_id = $db->insert('Auditorii', $test_data);
        echo "<p>Создана тестовая запись с ID: " . $new_id . "</p>";
        echo "<p>Обновите страницу и запустите тест снова</p>";
    } catch (Exception $e) {
        echo "<p>Не удалось создать тестовую запись: " . $e->getMessage() . "</p>";
    }
}
?>