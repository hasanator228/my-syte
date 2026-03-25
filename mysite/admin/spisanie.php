<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$message = '';
$error = '';

// Поиск
$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_field = isset($_GET['search_field']) ? $_GET['search_field'] : 'all';

// Добавление
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $data = [
        'kolvo' => $_POST['kolvo'],
        'reason' => $_POST['reason'],
        'responsible_person' => $_POST['responsible_person'],
        'spisanie_date' => $_POST['spisanie_date'],
        'auditoriya_id' => $_POST['auditoriya_id'],
        'inventNom' => $_POST['inventNom']
    ];
    
    try {
        $db->insert('spisanie', $data);
        $message = $lang['success_add'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Редактирование - ИСПРАВЛЕНО!!!
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $data = [
        'kolvo' => $_POST['kolvo'],
        'reason' => $_POST['reason'],
        'responsible_person' => $_POST['responsible_person'],
        'spisanie_date' => $_POST['spisanie_date'],
        'auditoriya_id' => $_POST['auditoriya_id'],
        'inventNom' => $_POST['inventNom']
    ];
    
    try {
        $result = $db->update('spisanie', $data, "id = ?", [$id]);
        
        if ($result !== false) {
            $message = $lang['success_edit'] . " (Обновлено записей: $result)";
        } else {
            throw new Exception("Не удалось обновить запись");
        }
        
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Удаление
if (isset($_GET['delete'])) {
    try {
        $db->delete('spisanie', "id = ?", [$_GET['delete']]);
        $message = $lang['success_delete'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Данные для редактирования
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $db->fetchOne("SELECT * FROM spisanie WHERE id = ?", [$_GET['edit']]);
}

// Получаем списки для выпадающих списков
$auditoriums = $db->fetchAll("SELECT id, name FROM Auditorii ORDER BY name");
$equipment = $db->fetchAll("SELECT inventNom, name FROM oborud ORDER BY name");

// Построение запроса с поиском
$sql = "
    SELECT s.*, a.name as auditorium_name, o.name as equipment_name 
    FROM spisanie s
    LEFT JOIN Auditorii a ON s.auditoriya_id = a.id
    LEFT JOIN oborud o ON s.inventNom = o.inventNom
";
$params = [];

if (!empty($search)) {
    $sql .= " WHERE ";
    if ($search_field == 'all') {
        $sql .= "o.name LIKE ? OR a.name LIKE ? OR s.reason LIKE ? OR s.responsible_person LIKE ? OR s.inventNom LIKE ?";
        $params = ["%$search%", "%$search%", "%$search%", "%$search%", "%$search%"];
    } elseif ($search_field == 'equipment') {
        $sql .= "o.name LIKE ?";
        $params = ["%$search%"];
    } elseif ($search_field == 'auditorium') {
        $sql .= "a.name LIKE ?";
        $params = ["%$search%"];
    } elseif ($search_field == 'inventNom') {
        $sql .= "s.inventNom LIKE ?";
        $params = ["%$search%"];
    } elseif ($search_field == 'reason') {
        $sql .= "s.reason LIKE ?";
        $params = ["%$search%"];
    } elseif ($search_field == 'responsible') {
        $sql .= "s.responsible_person LIKE ?";
        $params = ["%$search%"];
    }
}

$sql .= " ORDER BY s.spisanie_date DESC";
$writeoffs = $db->fetchAll($sql, $params);
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title_write_off'] ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <h1><?= SITE_NAME ?> - <?= $lang['write_off'] ?></h1>
                </div>
                <div class="user-info">
                    <?= $_SESSION['username'] ?> | <a href="../logout.php"><?= $lang['logout'] ?></a>
                </div>
            </div>
            
            <nav class="admin-nav">
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="oborud.php"><?= $lang['equipment'] ?></a></li>
                    <li><a href="auditorii.php"><?= $lang['auditoriums'] ?></a></li>
                    <li><a href="place.php"><?= $lang['placement'] ?></a></li>
                    <li><a href="spisanie.php" class="active"><?= $lang['write_off'] ?></a></li>
                </ul>
            </nav>
        </header>
        
        <main class="admin-content">
            <h1><?= $lang['title_write_off'] ?></h1>
            
            <?php if ($message): ?>
                <div class="success"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <!-- Форма поиска -->
            <div class="search-container">
                <form method="GET" action="spisanie.php" class="search-form">
                    <div class="search-box">
                        <select name="search_field">
                            <option value="all" <?= $search_field == 'all' ? 'selected' : '' ?>>Все поля</option>
                            <option value="equipment" <?= $search_field == 'equipment' ? 'selected' : '' ?>>Оборудование</option>
                            <option value="auditorium" <?= $search_field == 'auditorium' ? 'selected' : '' ?>>Аудитория</option>
                            <option value="inventNom" <?= $search_field == 'inventNom' ? 'selected' : '' ?>>Инв. номер</option>
                            <option value="reason" <?= $search_field == 'reason' ? 'selected' : '' ?>>Причина</option>
                            <option value="responsible" <?= $search_field == 'responsible' ? 'selected' : '' ?>>Ответственный</option>
                        </select>
                        <input type="text" name="search" value="<?= h($search) ?>" placeholder="Поиск...">
                        <button type="submit" class="btn-search">Найти</button>
                        <?php if (!empty($search)): ?>
                            <a href="spisanie.php" class="btn-clear">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Форма добавления/редактирования -->
            <div class="form-container">
                <h2><?= $edit_data ? $lang['edit_record'] : $lang['add_record'] ?></h2>
                <form method="POST" action="spisanie.php">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="edit" value="1">
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php else: ?>
                        <input type="hidden" name="add" value="1">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="inventNom">Оборудование *</label>
                        <select id="inventNom" name="inventNom" required>
                            <option value="">-- Выберите оборудование --</option>
                            <?php foreach ($equipment as $e): ?>
                                <option value="<?= h($e['inventNom']) ?>" <?= ($edit_data && $edit_data['inventNom'] == $e['inventNom']) ? 'selected' : '' ?>>
                                    <?= h($e['name']) ?> (<?= h($e['inventNom']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="auditoriya_id">Аудитория</label>
                        <select id="auditoriya_id" name="auditoriya_id">
                            <option value="">-- Не выбрано --</option>
                            <?php foreach ($auditoriums as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= ($edit_data && $edit_data['auditoriya_id'] == $a['id']) ? 'selected' : '' ?>>
                                    <?= h($a['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="kolvo">Количество *</label>
                        <input type="number" id="kolvo" name="kolvo" 
                               value="<?= $edit_data ? h($edit_data['kolvo']) : '1' ?>" 
                               required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label for="reason">Причина списания</label>
                        <textarea id="reason" name="reason" rows="3"><?= $edit_data ? h($edit_data['reason']) : '' ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="responsible_person">Ответственное лицо</label>
                        <input type="text" id="responsible_person" name="responsible_person" 
                               value="<?= $edit_data ? h($edit_data['responsible_person']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="spisanie_date">Дата списания</label>
                        <input type="date" id="spisanie_date" name="spisanie_date" 
                               value="<?= $edit_data ? h($edit_data['spisanie_date']) : date('Y-m-d') ?>">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><?= $lang['save'] ?></button>
                        <?php if ($edit_data): ?>
                            <a href="spisanie.php" class="btn-secondary"><?= $lang['cancel'] ?></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Таблица списаний -->
            <div class="table-container">
                <h2>Список списаний <?php if (!empty($search)): ?>(результаты поиска: <?= count($writeoffs) ?>)<?php endif; ?></h2>
                
                <?php if (empty($writeoffs)): ?>
                    <p><?= $lang['no_data'] ?></p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Оборудование</th>
                                <th>Инв. номер</th>
                                <th>Аудитория</th>
                                <th>Кол-во</th>
                                <th>Причина</th>
                                <th>Ответственный</th>
                                <th>Дата</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($writeoffs as $item): ?>
                                <tr>
                                    <td><?= h($item['id']) ?></td>
                                    <td><?= h($item['equipment_name'] ?? 'Неизвестно') ?></td>
                                    <td><?= h($item['inventNom']) ?></td>
                                    <td><?= h($item['auditorium_name'] ?? 'Неизвестно') ?></td>
                                    <td><?= h($item['kolvo']) ?></td>
                                    <td><?= h($item['reason']) ?></td>
                                    <td><?= h($item['responsible_person']) ?></td>
                                    <td><?= h($item['spisanie_date']) ?></td>
                                    <td class="actions">
                                        <a href="spisanie.php?edit=<?= $item['id'] ?>" class="btn-edit"><?= $lang['edit'] ?></a>
                                        <a href="spisanie.php?delete=<?= $item['id'] ?>" class="btn-delete" onclick="return confirm('<?= $lang['confirm_delete'] ?>')"><?= $lang['delete'] ?></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
        
        <footer class="footer">
            <p>&copy; 2026 <?= SITE_NAME ?></p>
        </footer>
    </div>
</body>
</html>