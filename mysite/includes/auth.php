<?php
require_once 'config.php';

function isAuthenticated() {
    return isset($_SESSION['user']) && $_SESSION['user'] === true;
}

function isAdmin() {
    return isset($_SESSION['username']) && $_SESSION['username'] === 'admin';
}

function requireAuth() {
    if (!isAuthenticated()) {
        header('Location: /login.php');
        exit;
    }
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('Location: /index.php');
        exit;
    }
}

function login($username, $password) {
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['user'] = true;
        $_SESSION['username'] = $username;
        return true;
    }
    return false;
}

function logout() {
    $_SESSION['user'] = false;
    unset($_SESSION['username']);
    session_destroy();
}
?>