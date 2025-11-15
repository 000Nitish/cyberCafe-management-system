<?php
require_once 'config.php';

if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please provide email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = 'No user found with that email.';
        } elseif ($user['role'] !== 'admin') {
            $error = 'This account is not an admin.';
        } elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header('Location: admin/dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login | CyberCafe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }
    .login-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(255,255,255,0.1);
        padding: 40px 35px;
        width: 100%;
        max-width: 420px;
        transition: all 0.3s ease;
    }
    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    }
    .login-card h3 {
        font-weight: 600;
        color: #333;
    }
    .form-control {
        border-radius: 10px;
        padding: 10px 14px;
    }
    .btn-primary {
        border-radius: 10px;
        padding: 10px;
        background: linear-gradient(90deg, #007bff, #6610f2);
        border: none;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(90deg, #6610f2, #007bff);
        transform: scale(1.02);
    }
    .alert {
        border-radius: 10px;
    }
    .footer-text {
        margin-top: 15px;
        font-size: 0.9rem;
    }
    a {
        color: #6610f2;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-card text-center">
    <h3 class="mb-4">🔐 Admin Login</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <div class="footer-text">
        <a href="index.php">← Back to Home</a>
    </div>
  </div>
</body>
</html>
