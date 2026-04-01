<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Set a cookie for "remember me" if exists
if (isset($_COOKIE['remember_email'])) {
    $remembered_email = $_COOKIE['remember_email'];
} else {
    $remembered_email = "";
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require 'db.php';

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $remember = isset($_POST['remember']);

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password!";
    } else {
        // Fetch user by email
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Set cookie if Remember Me checked (expires in 7 days)
                if ($remember) {
                    setcookie("remember_email", $email, time() + (7 * 24 * 60 * 60), "/");
                } else {
                    // Clear cookie if not checked
                    setcookie("remember_email", "", time() - 3600, "/");
                }

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "No account found with this email!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>InvoicePro - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f4ff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: white;
      border-radius: 16px;
      padding: 40px;
      width: 420px;
      max-width: 95vw;
      box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }
    .brand { color: #0d6efd; font-weight: 800; font-size: 26px; }
  </style>
</head>
<body>
<div class="login-card">
  <div class="text-center mb-4">
    <div class="brand">InvoicePro</div>
    <p class="text-muted mt-1">Login to your account</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="login.php">
    <div class="mb-3">
      <label class="form-label fw-semibold">Email Address</label>
      <input type="email" name="email" class="form-control"
             placeholder="email@example.com"
             value="<?= htmlspecialchars($remembered_email) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Your password" required>
    </div>
    <div class="mb-4 d-flex justify-content-between align-items-center">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe"
               <?= $remembered_email ? 'checked' : '' ?>>
        <label class="form-check-label text-muted" for="rememberMe">Remember Me</label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Login</button>
  </form>

  <p class="text-center mt-3 text-muted">
    Don't have an account? <a href="register.php">Register here</a>
  </p>
</div>
</body>
</html>
