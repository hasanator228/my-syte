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
        'name' => $_POST['name'],
        'Type' => $_POST['type']
    ];
    
    try {
        $db->insert('Auditorii', $data);
        $message = $lang['success_add'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// ИСПРАВЛЕННОЕ РЕДАКТИРОВАНИЕ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $data = [
        'name' => $_POST['name'],
        'Type' => $_POST['type']
    ];
    
    try {
        // Используем именованный параметр :id
        $result = $db->update('Auditorii', $data, "id = :id", [':id' => $id]);
        
        if ($result !== false && $result > 0) {
            $message = $lang['success_edit'] . " (Обновлено записей: $result)";
        } elseif ($result === 0) {
            $message = "Запись найдена, но данные не изменились";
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
        $db->delete('Auditorii', "id = ?", [$_GET['delete']]);
        $message = $lang['success_delete'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Данные для редактирования
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $db->fetchOne("SELECT * FROM Auditorii WHERE id = ?", [$_GET['edit']]);
}

// Построение запроса с поиском
$sql = "SELECT * FROM Auditorii";
$params = [];

if (!empty($search)) {
    if ($search_field == 'all') {
        $sql .= " WHERE name LIKE ? OR Type LIKE ?";
        $params = ["%$search%", "%$search%"];
    } else {
        $sql .= " WHERE $search_field LIKE ?";
        $params = ["%$search%"];
    }
}

$sql .= " ORDER BY name";
$auditoriums = $db->fetchAll($sql, $params);
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title_auditoriums'] ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <h1><?= SITE_NAME ?> - <?= $lang['auditoriums'] ?></h1>
                </div>
                <div class="user-info">
                    <?= $_SESSION['username'] ?> | <a href="../logout.php"><?= $lang['logout'] ?></a>
                </div>
            </div>
            
            <nav class="admin-nav">
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="oborud.php"><?= $lang['equipment'] ?></a></li>
                    <li><a href="auditorii.php" class="active"><?= $lang['auditoriums'] ?></a></li>
                    <li><a href="place.php"><?= $lang['placement'] ?></a></li>
                    <li><a href="spisanie.php"><?= $lang['write_off'] ?></a></li>
                </ul>
            </nav>
        </header>
        
        <main class="admin-content">
            <h1><?= $lang['title_auditoriums'] ?></h1>
            
            <?php if ($message): ?>
                <div class="success"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <!-- Форма поиска -->
            <div class="search-container">
                <form method="GET" action="auditorii.php" class="search-form">
                    <div class="search-box">
                        <select name="search_field">
                            <option value="all" <?= $search_field == 'all' ? 'selected' : '' ?>>Все поля</option>
                            <option value="name" <?= $search_field == 'name' ? 'selected' : '' ?>>Название</option>
                            <option value="Type" <?= $search_field == 'Type' ? 'selected' : '' ?>>Тип</option>
                        </select>
                        <input type="text" name="search" value="<?= h($search) ?>" placeholder="Поиск...">
                        <button type="submit" class="btn-search">Найти</button>
                        <?php if (!empty($search)): ?>
                            <a href="auditorii.php" class="btn-clear">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Форма добавления/редактирования -->
            <div class="form-container">
                <h2><?= $edit_data ? $lang['edit_record'] : $lang['add_record'] ?></h2>
                <form method="POST" action="auditorii.php">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="edit" value="1">
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php else: ?>
                        <input type="hidden" name="add" value="1">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Название аудитории *</label>
                        <input type="text" id="name" name="name" 
                               value="<?= $edit_data ? h($edit_data['name']) : '' ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="type">Тип аудитории</label>
                        <input type="text" id="type" name="type" 
                               value="<?= $edit_data ? h($edit_data['Type']) : '' ?>">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><?= $lang['save'] ?></button>
                        <?php if ($edit_data): ?>
                            <a href="auditorii.php" class="btn-secondary"><?= $lang['cancel'] ?></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Таблица аудиторий -->
            <div class="table-container">
                <h2>Список аудиторий <?php if (!empty($search)): ?>(результаты поиска: <?= count($auditoriums) ?>)<?php endif; ?></h2>
                
                <?php if (empty($auditoriums)): ?>
                    <p><?= $lang['no_data'] ?></p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Тип</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($auditoriums as $item): ?>
                                <tr>
                                    <td><?= h($item['id']) ?></td>
                                    <td><?= h($item['name']) ?></td>
                                    <td><?= h($item['Type']) ?></td>
                                    <td class="actions">
                                        <a href="auditorii.php?edit=<?= $item['id'] ?>" class="btn-edit"><?= $lang['edit'] ?></a>
                                        <a href="auditorii.php?delete=<?= $item['id'] ?>" class="btn-delete" onclick="return confirm('<?= $lang['confirm_delete'] ?>')"><?= $lang['delete'] ?></a>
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