<?php
// customer/start_session.php
require_once '../config.php';
if (!isLoggedIn() || isAdmin()) { header('Location: ../login.php'); exit; }

$userId = $_SESSION['user_id'];
$system_id = intval($_POST['system_id'] ?? 0);

// prevent multiple active sessions
$stmt = $pdo->prepare("SELECT id FROM sessions WHERE user_id = ? AND end_time IS NULL LIMIT 1");
$stmt->execute([$userId]);
if ($stmt->fetch()) { header('Location: dashboard.php'); exit; }

// check system availability
$stmt = $pdo->prepare("SELECT * FROM systems WHERE id = ? FOR UPDATE");
$stmt->execute([$system_id]);
$sys = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$sys || $sys['status'] !== 'available') { header('Location: dashboard.php'); exit; }

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO sessions (user_id, system_id, start_time) VALUES (?, ?, NOW())");
    $stmt->execute([$userId, $system_id]);
    $stmt = $pdo->prepare("UPDATE systems SET status = 'occupied' WHERE id = ?");
    $stmt->execute([$system_id]);
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
}
header('Location: dashboard.php');
exit;
?>