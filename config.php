<?php
// config.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'cybercafe';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

function isLoggedIn(){
    return isset($_SESSION['user_id']);
}
function isAdmin(){
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

function getSetting($key) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE name = ? LIMIT 1");
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['value'] : '';
}

?>