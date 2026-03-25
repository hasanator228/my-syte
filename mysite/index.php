<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <!-- Шапка -->
        <header class="header">
            <div class="header-top">
                <div class="logo">
                    <img src="assets/images/logo.png" alt="Logo" height="60">
                    <h1><?= $_SESSION['lang'] === 'ru' ? SITE_NAME : SITE_NAME_EN ?></h1>
                </div>
                <div class="language-switcher">
                    <a href="?lang=ru" class="<?= $_SESSION['lang'] === 'ru' ? 'active' : '' ?>">РУС</a>
                    <a href="?lang=en" class="<?= $_SESSION['lang'] === 'en' ? 'active' : '' ?>">ENG</a>
                </div>
            </div>
            
            <!-- Навигация -->
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="active"><?= $lang['home'] ?></a></li>
                    <li><a href="query.php"><?= $lang['queries'] ?></a></li>
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']): ?>
                        <li><a href="admin/"><?= $lang['admin'] ?></a></li>
                        <li><a href="logout.php"><?= $lang['logout'] ?> (<?= $_SESSION['username'] ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php"><?= $lang['login'] ?></a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <!-- Поиск -->
            <div class="search-box">
                <form action="query.php" method="GET">
                    <input type="text" name="search" placeholder="<?= $lang['search'] ?>...">
                    <button type="submit">🔍</button>
                </form>
            </div>
        </header>
        
        <!-- Основной контент -->
        <main class="main-content">
            <div class="content-wrapper">
                <!-- Баннер -->
                <div class="banner">
                    <img src="assets/images/banner.jpg" alt="Banner" width="100%">
                </div>
                
                <!-- Сетка контента -->
                <div class="content-grid">
                    <!-- О компании -->
                    <div class="about-section">
                        <h2><?= $lang['about_company'] ?></h2>
                        <p><?= $lang['about_text'] ?></p>
                        <a href="https://tatuga.ru/wp3/" class="read-more" target="_blank">Подробнее →</a>
                    </div>
                    
                    <!-- Центральная колонка: Новости -->
<div class="news-section">
    <h2><?= $lang['news_title'] ?></h2>
    
    <div class="news-item">
        <span class="news-date">20 февраля 2026</span>
        <h3>Серебро по волейболу на Спартакиаде области!</h3>
        <p>С 16 по 20 февраля в Челябинске прошли финальные соревнования по волейболу. Команда девушек Троицкого АТК завоевала 2 место, уступив в красивейшем финале команде Челябинского юридического колледжа. Поздравляем тренера Васильеву Е.А. и наших серебряных призеров!</p>
        
    </div>
    
    <div class="news-item">
        <span class="news-date">14 февраля 2026</span>
        <h3>День открытых дверей собрал более 150 гостей</h3>
        <p>Будущие абитуриенты из Екатеринбурга, Магнитогорска, Челябинска и других городов посетили колледж. Гости познакомились с аудиториями, лабораториями, общежитиями и прошли увлекательные мастер-классы по 3D-моделированию, электронике и управлению БПЛА.</p>
        
    </div>
    
    <div class="news-item">
        <span class="news-date">6 февраля 2026</span>
        <h3>Смотр-конкурс самодеятельности ко Дню авиации</h3>
        <p>В преддверии Дня работника гражданской авиации и 55-летия МГТУ ГА в колледже прошел традиционный конкурс среди отделений. I место разделили отделения "Техническая эксплуатация летательных аппаратов и двигателей" и "Производство и обслуживание авиационной техники".</p>
        
    </div>
</div>
                    
                    <!-- Правая колонка: Контактная информация -->
		    <div class="contacts-section">
    		    	<h2><?= $lang['contact_info'] ?></h2>
    			<p><strong><?= $lang['phone'] ?>:</strong> <?= $lang['phone_value'] ?></p>
    			<p><strong><?= $lang['schedule'] ?>:</strong> <?= $lang['schedule_value'] ?></p>
    			<p><strong><?= $lang['address'] ?>:</strong> <?= $lang['address_value'] ?></p>
		   </div>
            </div>
        </main>
        
        <!-- Футер -->
        <footer class="footer">
            <p>&copy; 2026 <?= SITE_NAME ?>. Все права защищены.</p>
        </footer>
    </div>
</body>
</html>