<?php
require_once 'config.php';
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'customer/dashboard.php'));
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'customer/dashboard.php'));
        exit;
    } else {
        $err = "Invalid email or password!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Smart Cyber Café</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background: linear-gradient(135deg, #151616ff, #00c6ff);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }
    .login-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        padding: 2rem;
        width: 100%;
        max-width: 420px;
        color: #fff;
    }
    .login-card h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }
    .form-control {
        border-radius: 10px;
        border: none;
        box-shadow: none;
        padding: 0.75rem;
    }
    .btn-custom {
        width: 100%;
        background: #615e5aff;
        color: white;
        font-weight: 500;
        border-radius: 10px;
        padding: 0.75rem;
        border: none;
        transition: 0.3s;
    }
    .btn-custom:hover {
        background: #ffa733;
        transform: translateY(-2px);
    }
    a {
        color: #fff;
        text-decoration: underline;
    }
    .alert {
        border-radius: 10px;
    }
  </style>
</head>
<body>
    <div class="login-card text-light">
        <h2>🔐 Login</h2>
        <?php if ($err): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success text-center">Registration successful! Please log in.</div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <input type="email" name="email" placeholder="Email address" class="form-control" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" placeholder="Password" class="form-control" required>
            </div>
            <button type="submit" class="btn-custom">Login</button>
        </form>

        <p class="mt-3 text-center">
            Don’t have an account? <a href="register.php">Register here</a>
        </p>
    </div>
</body>
</html>
