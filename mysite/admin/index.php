<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

// Получаем статистику с правильными названиями таблиц
$equipment_count = 0;
$auditoriums_count = 0;
$placement_count = 0;
$writeoff_count = 0;

try {
    $result = $db->fetchOne("SELECT COUNT(*) as count FROM oborud");
    $equipment_count = $result ? $result['count'] : 0;
} catch (Exception $e) {}

try {
    // ВАЖНО: таблица называется Auditorii
    $result = $db->fetchOne("SELECT COUNT(*) as count FROM Auditorii");
    $auditoriums_count = $result ? $result['count'] : 0;
} catch (Exception $e) {}

try {
    $result = $db->fetchOne("SELECT COUNT(*) as count FROM place");
    $placement_count = $result ? $result['count'] : 0;
} catch (Exception $e) {}

try {
    $result = $db->fetchOne("SELECT COUNT(*) as count FROM spisanie");
    $writeoff_count = $result ? $result['count'] : 0;
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['title_admin'] ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <h1><?= SITE_NAME ?> - <?= $lang['admin'] ?></h1>
                </div>
                <div class="user-info">
                    <?= $_SESSION['username'] ?> | <a href="../logout.php"><?= $lang['logout'] ?></a>
                </div>
            </div>
            
            <nav class="admin-nav">
                <ul>
                    <li><a href="index.php" class="active">Главная</a></li>
                    <li><a href="oborud.php"><?= $lang['equipment'] ?></a></li>
                    <li><a href="auditorii.php"><?= $lang['auditoriums'] ?></a></li>
                    <li><a href="place.php"><?= $lang['placement'] ?></a></li>
                    <li><a href="spisanie.php"><?= $lang['write_off'] ?></a></li>
                    <li><a href="../index.php">На сайт</a></li>
                </ul>
            </nav>
        </header>
        
        <main class="admin-content">
            <h1><?= $lang['title_admin'] ?></h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?= $lang['equipment'] ?></h3>
                    <div class="stat-number"><?= $equipment_count ?></div>
                    <a href="oborud.php" class="btn-small">Управлять</a>
                </div>
                
                <div class="stat-card">
                    <h3><?= $lang['auditoriums'] ?></h3>
                    <div class="stat-number"><?= $auditoriums_count ?></div>
                    <a href="auditorii.php" class="btn-small">Управлять</a>
                </div>
                
                <div class="stat-card">
                    <h3><?= $lang['placement'] ?></h3>
                    <div class="stat-number"><?= $placement_count ?></div>
                    <a href="place.php" class="btn-small">Управлять</a>
                </div>
                
                <div class="stat-card">
                    <h3><?= $lang['write_off'] ?></h3>
                    <div class="stat-number"><?= $writeoff_count ?></div>
                    <a href="spisanie.php" class="btn-small">Управлять</a>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Быстрые действия</h2>
                <div class="action-buttons">
                    <a href="oborud.php?action=add" class="btn-primary">Добавить оборудование</a>
                    <a href="auditorii.php?action=add" class="btn-primary">Добавить аудиторию</a>
                    <a href="place.php?action=add" class="btn-primary">Добавить размещение</a>
                    <a href="../query.php" class="btn-primary">Перейти к запросам</a>
                </div>
            </div>
        </main>
        
        <footer class="footer">
            <p>&copy; 2026 <?= SITE_NAME ?></p>
        </footer>
    </div>
</body>
</html>