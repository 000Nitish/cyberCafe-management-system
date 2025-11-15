<?php
require_once '../config.php';
require_once '../functions.php';
if (!isLoggedIn() || !isAdmin()) { header('Location: ../login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_system'])) {
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $stmt = $pdo->prepare("INSERT INTO systems (name, status) VALUES (?, 'available')");
            $stmt->execute([$name]);
        }
    }
    if (isset($_POST['set_rate'])) {
        $rate = trim($_POST['rate'] ?? '');
        if ($rate !== '') {
            $stmt = $pdo->prepare("INSERT INTO settings (keyname, value) VALUES ('rate_per_minute', ?) ON DUPLICATE KEY UPDATE value = VALUES(value)");
            $stmt->execute([$rate]);
        }
    }
    header('Location: dashboard.php');
    exit;
}

$systems = getAvailableSystems();
$rate = getSetting('rate_per_minute');
?>
<!doctype html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <div class="d-flex justify-content-between">
    <h3>Admin Dashboard</h3>
    <div><a href="../logout.php" class="btn btn-sm btn-secondary">Logout</a></div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <h5>Systems</h5>
      <table class="table">
        <tr><th>ID</th><th>Name</th><th>Status</th></tr>
        <?php foreach($systems as $s): ?>
          <tr>
            <td><?=intval($s['id'])?></td>
            <td><?=htmlspecialchars($s['name'])?></td>
            <td><?=htmlspecialchars($s['status'])?></td>
          </tr>
        <?php endforeach; ?>
      </table>

      <form method="post" class="row g-2">
        <div class="col"><input name="name" class="form-control" placeholder="System name (e.g., PC-4)"></div>
        <div class="col-auto"><button name="add_system" class="btn btn-primary">Add System</button></div>
      </form>
    </div>

    <div class="col-md-6">
      <h5>Settings</h5>
      <form method="post" class="mb-3">
        <label>Rate per minute (current: <?=htmlspecialchars($rate)?>)</label>
        <div class="d-flex">
          <input name="rate" value="<?=htmlspecialchars($rate)?>" class="form-control">
          <button name="set_rate" class="btn btn-primary ms-2">Set Rate</button>
        </div>
      </form>

      <h5>Admin Tools</h5>
      <div class="d-grid gap-2">
        <a class="btn btn-outline-secondary" href="reports.php">View Reports</a>
        <a class="btn btn-outline-secondary" href="manage_sessions.php">Manage Sessions</a>
        <a class="btn btn-outline-secondary" href="users.php">User Management</a>
        <a class="btn btn-outline-secondary" href="export_csv.php">Export Sessions CSV</a>
      </div>
    </div>
  </div>
</body>
</html>
