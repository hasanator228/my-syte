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
        'idAudit' => $_POST['idAudit'],
        'kolvo' => $_POST['kolvo'],
        'idOborud' => $_POST['idOborud']
    ];
    
    try {
        $db->insert('place', $data);
        $message = $lang['success_add'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Редактирование - ИСПРАВЛЕНО!!!
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $data = [
        'idAudit' => $_POST['idAudit'],
        'kolvo' => $_POST['kolvo'],
        'idOborud' => $_POST['idOborud']
    ];
    
    try {
        $result = $db->update('place', $data, "id = ?", [$id]);
        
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
        $db->delete('place', "id = ?", [$_GET['delete']]);
        $message = $lang['success_delete'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Данные для редактирования
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $db->fetchOne("SELECT * FROM place WHERE id = ?", [$_GET['edit']]);
}

// Получаем списки для выпадающих списков
$auditoriums = $db->fetchAll("SELECT id, name FROM Auditorii ORDER BY name");
$equipment = $db->fetchAll("SELECT inventNom, name FROM oborud ORDER BY name");

// Построение запроса с поиском
$sql = "
    SELECT p.*, a.name as auditorium_name, o.name as equipment_name 
    FROM place p
    LEFT JOIN Auditorii a ON p.idAudit = a.id
    LEFT JOIN oborud o ON p.idOborud = o.inventNom
";
$params = [];

if (!empty($search)) {
    $sql .= " WHERE ";
    if ($search_field == 'all') {
        $sql .= "a.name LIKE ? OR o.name LIKE ? OR o.inventNom LIKE ?";
        $params = ["%$search%", "%$search%", "%$search%"];
    } elseif ($search_field == 'auditorium') {
        $sql .= "a.name LIKE ?";
        $params = ["%$search%"];
    } elseif ($search_field == 'equipment') {
        $sql .= "o.name LIKE ?";
        $params = ["%$search%"];
    } elseif ($search_field == 'inventNom') {
        $sql .= "o.inventNom LIKE ?";
        $params = ["%$search%"];
    }
}

$sql .= " ORDER BY a.name, o.name";
$placements = $db->fetchAll($sql, $params);
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title_placement'] ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <h1><?= SITE_NAME ?> - <?= $lang['placement'] ?></h1>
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
                    <li><a href="place.php" class="active"><?= $lang['placement'] ?></a></li>
                    <li><a href="spisanie.php"><?= $lang['write_off'] ?></a></li>
                </ul>
            </nav>
        </header>
        
        <main class="admin-content">
            <h1><?= $lang['title_placement'] ?></h1>
            
            <?php if ($message): ?>
                <div class="success"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <!-- Форма поиска -->
            <div class="search-container">
                <form method="GET" action="place.php" class="search-form">
                    <div class="search-box">
                        <select name="search_field">
                            <option value="all" <?= $search_field == 'all' ? 'selected' : '' ?>>Все поля</option>
                            <option value="auditorium" <?= $search_field == 'auditorium' ? 'selected' : '' ?>>Аудитория</option>
                            <option value="equipment" <?= $search_field == 'equipment' ? 'selected' : '' ?>>Оборудование</option>
                            <option value="inventNom" <?= $search_field == 'inventNom' ? 'selected' : '' ?>>Инв. номер</option>
                        </select>
                        <input type="text" name="search" value="<?= h($search) ?>" placeholder="Поиск...">
                        <button type="submit" class="btn-search">Найти</button>
                        <?php if (!empty($search)): ?>
                            <a href="place.php" class="btn-clear">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Форма добавления/редактирования -->
            <div class="form-container">
                <h2><?= $edit_data ? $lang['edit_record'] : $lang['add_record'] ?></h2>
                <form method="POST" action="place.php">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="edit" value="1">
                        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <?php else: ?>
                        <input type="hidden" name="add" value="1">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="idAudit">Аудитория *</label>
                        <select id="idAudit" name="idAudit" required>
                            <option value="">-- Выберите аудиторию --</option>
                            <?php foreach ($auditoriums as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= ($edit_data && $edit_data['idAudit'] == $a['id']) ? 'selected' : '' ?>>
                                    <?= h($a['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="idOborud">Оборудование *</label>
                        <select id="idOborud" name="idOborud" required>
                            <option value="">-- Выберите оборудование --</option>
                            <?php foreach ($equipment as $e): ?>
                                <option value="<?= h($e['inventNom']) ?>" <?= ($edit_data && $edit_data['idOborud'] == $e['inventNom']) ? 'selected' : '' ?>>
                                    <?= h($e['name']) ?> (<?= h($e['inventNom']) ?>)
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
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><?= $lang['save'] ?></button>
                        <?php if ($edit_data): ?>
                            <a href="place.php" class="btn-secondary"><?= $lang['cancel'] ?></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Таблица размещений -->
            <div class="table-container">
                <h2>Список размещений <?php if (!empty($search)): ?>(результаты поиска: <?= count($placements) ?>)<?php endif; ?></h2>
                
                <?php if (empty($placements)): ?>
                    <p><?= $lang['no_data'] ?></p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Аудитория</th>
                                <th>Оборудование</th>
                                <th>Инв. номер</th>
                                <th>Количество</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($placements as $item): ?>
                                <tr>
                                    <td><?= h($item['id']) ?></td>
                                    <td><?= h($item['auditorium_name'] ?? 'Неизвестно') ?></td>
                                    <td><?= h($item['equipment_name'] ?? 'Неизвестно') ?></td>
                                    <td><?= h($item['idOborud']) ?></td>
                                    <td><?= h($item['kolvo']) ?></td>
                                    <td class="actions">
                                        <a href="place.php?edit=<?= $item['id'] ?>" class="btn-edit"><?= $lang['edit'] ?></a>
                                        <a href="place.php?delete=<?= $item['id'] ?>" class="btn-delete" onclick="return confirm('<?= $lang['confirm_delete'] ?>')"><?= $lang['delete'] ?></a>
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