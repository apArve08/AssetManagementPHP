<?php
// login.php
require 'config.php';
if (is_logged_in()) header('Location: index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, display_name, password_hash, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && hash('sha256', $password) === $user['password_hash']) {
            // login
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'display_name' => $user['display_name'],
                'role' => $user['role']
            ];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - IT Asset</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(120deg,#f8fafc,#e6f0ff); min-height:100vh; display:flex; align-items:center; justify-content:center; }
    .card { width: 420px; border-radius:12px; box-shadow: 0 8px 30px rgba(20,40,80,0.08); }
    .brand { font-weight:700; color:#2b6cb0; letter-spacing:1px; }
  </style>
</head>
<body>
  <div class="card p-4">
    <div class="text-center mb-3">
      <div class="brand">IT Asset Management</div>
      <small class="text-muted">Sign in to manage users & assets</small>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-primary">Sign in</button>
      </div>
    </form>
    <div class="mt-3 text-muted small">Default admin: <strong>admin</strong> / <strong>admin123</strong></div>
  </div>
</body>
</html>