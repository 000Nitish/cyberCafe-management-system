<?php
// functions.php
require_once 'config.php';
/*
function getSetting($key){
    global $pdo;
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE keyname = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['value'] : null;
}
*/
function getAvailableSystems(){
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM systems ORDER BY id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getActiveSessionByUser($user_id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE user_id = ? AND end_time IS NULL LIMIT 1");
    $stmt->execute([$user_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>