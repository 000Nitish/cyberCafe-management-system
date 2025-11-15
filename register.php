<?php
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) $errors[] = "All fields are required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "This email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name, $email, $hash]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Smart Cyber Café</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <style>
      * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Poppins', sans-serif;
      }
      body {
          height: 100vh;
          background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
          display: flex;
          align-items: center;
          justify-content: center;
          color: #fff;
      }
      .card {
          width: 400px;
          background: rgba(255, 255, 255, 0.08);
          padding: 35px 40px;
          border-radius: 15px;
          backdrop-filter: blur(15px);
          box-shadow: 0 8px 32px rgba(0,0,0,0.3);
          text-align: center;
      }
      .card h2 {
          font-weight: 600;
          margin-bottom: 20px;
      }
      input {
          width: 100%;
          padding: 12px;
          margin: 10px 0;
          border: none;
          border-radius: 10px;
          outline: none;
          font-size: 0.95rem;
          background: rgba(255, 255, 255, 0.2);
          color: #fff;
          transition: 0.3s;
      }
      input::placeholder {
          color: #ddd;
      }
      input:focus {
          background: rgba(255, 255, 255, 0.3);
      }
      button {
          width: 100%;
          padding: 12px;
          margin-top: 10px;
          border: none;
          border-radius: 10px;
          background: #007bff;
          color: #fff;
          font-size: 1rem;
          cursor: pointer;
          transition: 0.3s;
      }
      button:hover {
          background: #0056b3;
      }
      .alert {
          background: rgba(255, 0, 0, 0.2);
          border: 1px solid rgba(255, 0, 0, 0.4);
          border-radius: 10px;
          padding: 10px;
          margin-bottom: 10px;
          color: #ffb3b3;
          font-size: 0.9rem;
      }
      p {
          margin-top: 15px;
      }
      a {
          color: #fff;
          text-decoration: none;
          font-weight: 500;
      }
      a:hover {
          text-decoration: underline;
      }
  </style>
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>

        <?php foreach($errors as $e): ?>
            <div class="alert"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="post">
            <input name="name" placeholder="Full Name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            <input name="email" type="email" placeholder="Email Address" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            <input name="password" type="password" placeholder="Create Password" required>
            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
