<?php
// customer/stop_session.php
require_once '../config.php';
require_once '../functions.php';

if (!isLoggedIn() || isAdmin()) { header('Location: ../login.php'); exit; }

$session_id = intval($_POST['session_id'] ?? 0);
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM sessions WHERE id = ? AND user_id = ? AND end_time IS NULL LIMIT 1");
$stmt->execute([$session_id, $userId]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) { header('Location: dashboard.php'); exit; }

$rate_per_min = floatval(getSetting('rate_per_minute') ?? 0.5);

$pdo->beginTransaction();
try {
    // compute duration and amount
    $stmt = $pdo->prepare("UPDATE sessions SET end_time = NOW() WHERE id = ?");
    $stmt->execute([$session_id]);

    // compute duration in minutes and amount
    $stmt = $pdo->prepare("SELECT TIMESTAMPDIFF(SECOND, start_time, end_time) AS secs FROM sessions WHERE id = ?");
    $stmt->execute([$session_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $secs = intval($row['secs']);
    $minutes = ceil($secs / 60.0); // charge per started minute
    $amount = $minutes * $rate_per_min;

    $stmt = $pdo->prepare("UPDATE sessions SET duration_minutes = ?, amount = ? WHERE id = ?");
    $stmt->execute([$minutes, $amount, $session_id]);

    // free system
    $stmt = $pdo->prepare("UPDATE systems SET status = 'available' WHERE id = ?");
    $stmt->execute([$session['system_id']]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
}

header('Location: dashboard.php');
exit;
?>