<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

$table = $_GET['table'] ?? '';
$id = $_GET['id'] ?? '';
$field = $_GET['field'] ?? 'id';

$allowed_tables = ['oborud', 'Audiitori', 'place', 'spisanie'];

if (!in_array($table, $allowed_tables) || empty($id)) {
    header('Location: index.php');
    exit;
}

try {
    if ($table === 'oborud') {
        $db->delete($table, "$field = ?", [$id]);
    } else {
        $db->delete($table, "$field = ?", [$id]);
    }
    
    $_SESSION['message'] = $lang['success_delete'];
} catch (Exception $e) {
    $_SESSION['error'] = $lang['error'] . ': ' . $e->getMessage();
}

// Возвращаемся на соответствующую страницу
switch ($table) {
    case 'oborud':
        header('Location: oborud.php');
        break;
    case 'Audiitori':
        header('Location: auditorii.php');
        break;
    case 'place':
        header('Location: place.php');
        break;
    case 'spisanie':
        header('Location: spisanie.php');
        break;
    default:
        header('Location: index.php');
}
exit;
?>