<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$message = '';
$error = '';

// Добавление
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $data = [
        'inventNom' => $_POST['inventNom'],
        'name' => $_POST['name'],
        'type' => $_POST['type'],
        'kolvo' => $_POST['kolvo'],
        'cena' => $_POST['cena'],
        'godZakupa' => $_POST['godZakupa']
    ];
    
    try {
        $db->insert('oborud', $data);
        $message = $lang['success_add'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Редактирование
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $inventNom = $_POST['original_inventNom'];
    $data = [
        'inventNom' => $_POST['inventNom'],
        'name' => $_POST['name'],
        'type' => $_POST['type'],
        'kolvo' => $_POST['kolvo'],
        'cena' => $_POST['cena'],
        'godZakupa' => $_POST['godZakupa']
    ];
    
    try {
        $db->update('oborud', $data, "inventNom = ?", [$inventNom]);
        $message = $lang['success_edit'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Удаление
if (isset($_GET['delete'])) {
    try {
        $db->delete('oborud', "inventNom = ?", [$_GET['delete']]);
        $message = $lang['success_delete'];
    } catch (Exception $e) {
        $error = $lang['error'] . ': ' . $e->getMessage();
    }
}

// Данные для редактирования
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $db->fetchOne("SELECT * FROM oborud WHERE inventNom = ?", [$_GET['edit']]);
}

// Список оборудования
$equipment = $db->fetchAll("SELECT * FROM oborud ORDER BY name");
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title_equipment'] ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <h1><?= SITE_NAME ?> - <?= $lang['equipment'] ?></h1>
                </div>
                <div class="user-info">
                    <?= $_SESSION['username'] ?> | <a href="../logout.php"><?= $lang['logout'] ?></a>
                </div>
            </div>
            
            <nav class="admin-nav">
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="oborud.php" class="active"><?= $lang['equipment'] ?></a></li>
                    <li><a href="auditorii.php"><?= $lang['auditoriums'] ?></a></li>
                    <li><a href="place.php"><?= $lang['placement'] ?></a></li>
                    <li><a href="spisanie.php"><?= $lang['write_off'] ?></a></li>
                </ul>
            </nav>
        </header>
        
        <main class="admin-content">
            <h1><?= $lang['title_equipment'] ?></h1>
            
            <?php if ($message): ?>
                <div class="success"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            
            <!-- Форма добавления/редактирования -->
            <div class="form-container">
                <h2><?= $edit_data ? $lang['edit_record'] : $lang['add_record'] ?></h2>
                <form method="POST" action="oborud.php">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="edit" value="1">
                        <input type="hidden" name="original_inventNom" value="<?= h($edit_data['inventNom']) ?>">
                    <?php else: ?>
                        <input type="hidden" name="add" value="1">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="inventNom">Инвентарный номер *</label>
                        <input type="text" id="inventNom" name="inventNom" 
                               value="<?= $edit_data ? h($edit_data['inventNom']) : '' ?>" 
                               required <?= $edit_data ? 'readonly' : '' ?>>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Название оборудования *</label>
                        <input type="text" id="name" name="name" 
                               value="<?= $edit_data ? h($edit_data['name']) : '' ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="type">Тип оборудования</label>
                        <input type="text" id="type" name="type" 
                               value="<?= $edit_data ? h($edit_data['type']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="kolvo">Количество *</label>
                        <input type="number" id="kolvo" name="kolvo" 
                               value="<?= $edit_data ? h($edit_data['kolvo']) : '1' ?>" 
                               required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label for="cena">Цена</label>
                        <input type="number" step="0.01" id="cena" name="cena" 
                               value="<?= $edit_data ? h($edit_data['cena']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="godZakupa">Год закупки</label>
                        <input type="number" id="godZakupa" name="godZakupa" 
                               value="<?= $edit_data ? h($edit_data['godZakupa']) : '' ?>" 
                               min="2000" max="<?= date('Y') ?>">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><?= $lang['save'] ?></button>
                        <?php if ($edit_data): ?>
                            <a href="oborud.php" class="btn-secondary"><?= $lang['cancel'] ?></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Таблица оборудования -->
            <div class="table-container">
                <h2>Список оборудования</h2>
                
                <?php if (empty($equipment)): ?>
                    <p><?= $lang['no_data'] ?></p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Инв. номер</th>
                                <th>Название</th>
                                <th>Тип</th>
                                <th>Кол-во</th>
                                <th>Цена</th>
                                <th>Год закупки</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($equipment as $item): ?>
                                <tr>
                                    <td><?= h($item['inventNom']) ?></td>
                                    <td><?= h($item['name']) ?></td>
                                    <td><?= h($item['type']) ?></td>
                                    <td><?= h($item['kolvo']) ?></td>
                                    <td><?= h($item['cena']) ?></td>
                                    <td><?= h($item['godZakupa']) ?></td>
                                    <td class="actions">
                                        <a href="oborud.php?edit=<?= urlencode($item['inventNom']) ?>" class="btn-edit"><?= $lang['edit'] ?></a>
                                        <a href="oborud.php?delete=<?= urlencode($item['inventNom']) ?>" class="btn-delete" onclick="return confirm('<?= $lang['confirm_delete'] ?>')"><?= $lang['delete'] ?></a>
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