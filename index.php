<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: customer/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Cyber Café Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-box {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 40px;
            width: 420px;
            color: #fff;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        footer {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
<div class="glass-box text-center">
    <h1 class="mb-3 fw-bold">Smart Cyber Café</h1>
    <p class="text-light mb-4">Manage sessions, billing, and reports efficiently</p>

    <div class="d-grid gap-3">
        <a href="admin_login.php" class="btn btn-primary btn-lg">Admin Login</a>
        <a href="login.php" class="btn btn-success btn-lg">Customer Login</a>
        <a href="register.php" class="btn btn-outline-light btn-lg">Customer Registration</a>
    </div>
    <footer class="mt-4 text-light">
        <p>
            Admin accounts must be created by the system owner. <br>
            © <?php echo date('Y'); ?> Cyber Café Management
        </p>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
