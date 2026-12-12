<?php
session_start();
$db = new mysqli(getenv('DB_HOST') ?: 'mysql-8.4', 'root', '', 'grand_hotel2');
$db->set_charset('utf8mb4');

// XSS dan himoya
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
// SQL injection dan himoya: tayyorlangan so'rov
function q($sql, $p = []) {
    global $db;
    $s = $db->prepare($sql);
    $s->execute($p ?: null);
    return $s;
}
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_ok() { return hash_equals(csrf(), $_POST['csrf'] ?? ''); }
