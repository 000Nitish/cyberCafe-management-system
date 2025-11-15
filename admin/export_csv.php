<?php
require_once '../config.php';
if (!isLoggedIn() || !isAdmin()) { header('Location: ../login.php'); exit; }

$filename = 'sessions_export_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="'.$filename.'";');

$out = fopen('php://output', 'w');
fputcsv($out, ['id','user','email','system','start_time','end_time','duration_minutes','amount']);

$stmt = $pdo->query("SELECT se.*, u.name as user_name, u.email as user_email, sys.name as system_name FROM sessions se JOIN users u ON se.user_id=u.id JOIN systems sys ON se.system_id=sys.id ORDER BY se.created_at DESC");
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($out, [
        $r['id'],
        $r['user_name'],
        $r['user_email'],
        $r['system_name'],
        $r['start_time'],
        $r['end_time'],
        $r['duration_minutes'],
        $r['amount']
    ]);
}
fclose($out);
exit;
?>