<?php
require_once '../config.php';
if (!isLoggedIn() || !isAdmin()) { header('Location: ../login.php'); exit; }

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("SELECT system_id FROM sessions WHERE id = ?");
    $stmt->execute([$id]);
    $s = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($s) {
        $pdo->beginTransaction();
        try {
            $pdo->prepare("DELETE FROM sessions WHERE id = ?")->execute([$id]);
            if ($s['system_id']) {
                $pdo->prepare("UPDATE systems SET status = 'available' WHERE id = ?")->execute([$s['system_id']]);
            }
            $pdo->commit();
        } catch (Exception $e) { $pdo->rollBack(); }
    }
    header('Location: manage_sessions.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);
    $end_time = $_POST['end_time'] ? trim($_POST['end_time']) : null;
    $amount = $_POST['amount'] !== '' ? floatval($_POST['amount']) : null;
    if ($end_time) {
        $pdo->prepare("UPDATE sessions SET end_time = ? WHERE id = ?")->execute([$end_time, $id]);
    }
    if ($amount !== null) {
        $pdo->prepare("UPDATE sessions SET amount = ? WHERE id = ?")->execute([$amount, $id]);
    }
    header('Location: manage_sessions.php'); exit;
}

$stmt = $pdo->query("SELECT se.*, u.name as user_name, sys.name as system_name FROM sessions se JOIN users u ON se.user_id=u.id JOIN systems sys ON se.system_id=sys.id ORDER BY se.created_at DESC");
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <title>Manage Sessions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h3>Manage Sessions</h3>
  <a href="dashboard.php" class="btn btn-secondary mb-2">Back</a>
  <table class="table table-sm">
    <tr><th>ID</th><th>User</th><th>System</th><th>Start</th><th>End</th><th>Duration</th><th>Amount</th><th>Actions</th></tr>
    <?php foreach($sessions as $s): ?>
      <tr>
        <td><?=intval($s['id'])?></td>
        <td><?=htmlspecialchars($s['user_name'])?></td>
        <td><?=htmlspecialchars($s['system_name'])?></td>
        <td><?=htmlspecialchars($s['start_time'])?></td>
        <td><?=htmlspecialchars($s['end_time'])?></td>
        <td><?=htmlspecialchars($s['duration_minutes'])?></td>
        <td><?=htmlspecialchars($s['amount'])?></td>
        <td>
          <button class="btn btn-sm btn-primary" onclick="openEdit(<?=intval($s['id'])?>,'<?=htmlspecialchars($s['end_time'] ?? '')?>','<?=htmlspecialchars($s['amount'] ?? '')?>')">Edit</button>
          <a class="btn btn-sm btn-danger" href="?delete=<?=intval($s['id'])?>" onclick="return confirm('Delete session?')">Delete</a>
          <a class="btn btn-sm btn-outline-secondary" href="../invoice.php?session_id=<?=intval($s['id'])?>" target="_blank">Invoice</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <div id="editForm" style="display:none; position:fixed; top:10%; left:50%; transform:translateX(-50%); background:white; border:1px solid #ccc; padding:20px; z-index:999;">
    <form method="post">
      <input type="hidden" name="edit_id" id="edit_id">
      <div class="mb-2"><label>End Time (YYYY-MM-DD HH:MM:SS) or leave empty</label>
        <input name="end_time" id="end_time" class="form-control"></div>
      <div class="mb-2"><label>Amount (optional)</label>
        <input name="amount" id="amount" class="form-control"></div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" onclick="closeEdit()">Cancel</button>
      </div>
    </form>
  </div>

  <script>
  function openEdit(id,end,amt){
    document.getElementById('edit_id').value = id;
    document.getElementById('end_time').value = end;
    document.getElementById('amount').value = amt;
    document.getElementById('editForm').style.display = 'block';
  }
  function closeEdit(){ document.getElementById('editForm').style.display = 'none'; }
  </script>
</body>
</html>
