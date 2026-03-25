<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($username, $password)) {
        header('Location: admin/');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="logo">
                <h1><?= SITE_NAME ?></h1>
            </div>
            <nav>
                <a href="index.php">На главную</a>
            </nav>
        </header>
        
        <main class="login-page">
            <div class="login-form">
                <h2>Вход в систему</h2>
                
                <?php if ($error): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="username">Логин:</label>
                        <input type="text" id="username" name="username" value="admin" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Пароль:</label>
                        <input type="password" id="password" name="password" value="admin" required>
                    </div>
                    
                    <button type="submit" class="btn-primary">Войти</button>
                </form>
                
                <p class="hint">Для входа используйте: admin / admin</p>
            </div>
        </main>
        
        <footer class="footer">
            <p>&copy; 2026 <?= SITE_NAME ?></p>
        </footer>
    </div>
</body>
</html>