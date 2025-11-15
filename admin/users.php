<?php
require_once '../config.php';
if (!isLoggedIn() || !isAdmin()) { header('Location: ../login.php'); exit; }

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    }
    header('Location: users.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role_id'])) {
    $id = intval($_POST['role_id']);
    $role = $_POST['role'] === 'admin' ? 'admin' : 'customer';
    $pdo->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$role, $id]);
    header('Location: users.php'); exit;
}

$stmt = $pdo->query("SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <title>User Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h3>User Management</h3>
  <a href="dashboard.php" class="btn btn-secondary mb-2">Back</a>
  <table class="table table-sm">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr>
    <?php foreach($users as $u): ?>
      <tr>
        <td><?=intval($u['id'])?></td>
        <td><?=htmlspecialchars($u['name'])?></td>
        <td><?=htmlspecialchars($u['email'])?></td>
        <td><?=htmlspecialchars($u['role'])?></td>
        <td><?=htmlspecialchars($u['created_at'])?></td>
        <td>
          <form method="post" style="display:inline;">
            <input type="hidden" name="role_id" value="<?=intval($u['id'])?>">
            <select name="role" onchange="this.form.submit()">
              <option value="customer" <?= $u['role']=='customer' ? 'selected' : '' ?>>Customer</option>
              <option value="admin" <?= $u['role']=='admin' ? 'selected' : '' ?>>Admin</option>
            </select>
          </form>
          <a class="btn btn-sm btn-danger" href="?delete=<?=intval($u['id'])?>" onclick="return confirm('Delete user?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
