<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$auditoriums = getAuditoriumsList();
$results = [];
$selected_auditorium = '';
$message = '';

if (isset($_GET['auditorium_id']) && !empty($_GET['auditorium_id'])) {
    $selected_auditorium = $_GET['auditorium_id'];
    
    try {
        $results = getEquipmentInAuditorium($selected_auditorium);
        
        $auditorium = $db->fetchOne("SELECT name FROM Auditorii WHERE id = ?", [$selected_auditorium]);
        $auditorium_name = $auditorium ? $auditorium['name'] : '';
        
        if (empty($results)) {
            $message = 'В выбранной аудитории нет оборудования';
        }
    } catch (Exception $e) {
        $message = 'Ошибка при выполнении запроса: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title_queries'] ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <h1><?= SITE_NAME ?></h1>
                </div>
                <div class="language-switcher">
                    <a href="?lang=ru" class="<?= $_SESSION['lang'] === 'ru' ? 'active' : '' ?>">РУС</a>
                    <a href="?lang=en" class="<?= $_SESSION['lang'] === 'en' ? 'active' : '' ?>">ENG</a>
                </div>
            </div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php"><?= $lang['home'] ?></a></li>
                    <li><a href="query.php" class="active"><?= $lang['queries'] ?></a></li>
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']): ?>
                        <li><a href="admin/"><?= $lang['admin'] ?></a></li>
                        <li><a href="logout.php"><?= $lang['logout'] ?></a></li>
                    <?php else: ?>
                        <li><a href="login.php"><?= $lang['login'] ?></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        
        <main class="main-content">
            <h1><?= $lang['title_queries'] ?></h1>
            
            <!-- Форма запроса -->
            <div class="form-container">
                <h2><?= $lang['equipment_in_auditorium'] ?></h2>
                <form method="GET" action="query.php">
                    <div class="form-group">
                        <label for="auditorium_id"><?= $lang['select_auditorium'] ?>:</label>
                        <select name="auditorium_id" id="auditorium_id" required>
                            <option value="">-- <?= $lang['select_auditorium'] ?> --</option>
                            <?php foreach ($auditoriums as $a): ?>
                                <option value="<?= $a['id'] ?>" <?= $selected_auditorium == $a['id'] ? 'selected' : '' ?>>
                                    <?= h($a['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary"><?= $lang['show_equipment'] ?></button>
                </form>
            </div>
            
            <!-- Результаты -->
            <?php if (!empty($results)): ?>
                <div class="table-container">
                    <h2>Оборудование в аудитории <?= h($auditorium_name) ?></h2>
                    
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>№</th>
                                <th><?= $lang['inventnom'] ?></th>
                                <th><?= $lang['name'] ?></th>
                                <th><?= $lang['type'] ?></th>
                                <th><?= $lang['quantity'] ?></th>
                                <th><?= $lang['purchase_year'] ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($results as $row): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= h($row['inventNom']) ?></td>
                                    <td><?= h($row['equipment_name']) ?></td>
                                    <td><?= h($row['type']) ?></td>
                                    <td><?= h($row['quantity']) ?></td>
                                    <td><?= h($row['purchase_year']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($message): ?>
                <div class="info"><?= $message ?></div>
            <?php endif; ?>
        </main>
        
        <footer class="footer">
            <p>&copy; 2026 <?= SITE_NAME ?></p>
        </footer>
    </div>
</body>
</html>