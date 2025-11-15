<?php
require_once '../config.php';
if (!isLoggedIn() || !isAdmin()) { header('Location: ../login.php'); exit; }

$stmt = $pdo->query("SELECT DATE(end_time) as day, SUM(amount) as total_income, COUNT(*) as sessions
                     FROM sessions WHERE end_time IS NOT NULL
                     GROUP BY DATE(end_time) ORDER BY DATE(end_time) DESC LIMIT 14");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT COUNT(DISTINCT user_id) as active_users FROM sessions WHERE end_time IS NULL");
$activeUsers = $stmt->fetch(PDO::FETCH_ASSOC)['active_users'];
?>
<!doctype html>
<html>
<head>
  <title>Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h3>Reports</h3>
  <p>Currently active users: <strong><?=intval($activeUsers)?></strong></p>
  <a class="btn btn-outline-secondary" href="export_csv.php">Export All Sessions CSV</a>
  <h5 class="mt-3">Daily Income / Sessions (recent)</h5>
  <table class="table">
    <tr><th>Date</th><th>Income</th><th>Sessions</th></tr>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=htmlspecialchars($r['day'])?></td>
        <td><?=number_format($r['total_income'],2)?></td>
        <td><?=intval($r['sessions'])?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p><a href="dashboard.php" class="btn btn-secondary">Back</a></p>
</body>
</html>
