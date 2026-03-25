<?php
require_once 'db.php';

function getAuditoriumsList() {
    global $db;
    // ВАЖНО: таблица называется Auditorii (с одной i в конце)
    return $db->fetchAll("SELECT id, name FROM Auditorii ORDER BY name");
}

function getEquipmentList() {
    global $db;
    return $db->fetchAll("SELECT inventNom, name FROM oborud ORDER BY name");
}

function getEquipmentInAuditorium($auditorium_id) {
    global $db;
    $sql = "
        SELECT 
            p.idOborud as inventNom,
            o.name as equipment_name,
            o.type,
            p.kolvo as quantity,
            o.godZakupa as purchase_year,
            a.name as auditorium_name
        FROM place p
        JOIN oborud o ON p.idOborud = o.inventNom
        JOIN Auditorii a ON p.idAudit = a.id
        WHERE p.idAudit = ?
        ORDER BY o.name
    ";
    return $db->fetchAll($sql, [$auditorium_id]);
}

function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>