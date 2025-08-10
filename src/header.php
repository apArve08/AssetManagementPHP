<?php
// header.php
require_once 'config.php';
if (!is_logged_in()) {
    header('Location: login.php'); exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>IT Asset - <?=htmlspecialchars($pageTitle ?? '')?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .nav-brand { font-weight:700; color:#2b6cb0; }
    .card-soft { border-radius:10px; box-shadow: 0 3px 15px rgba(20,40,80,0.04); }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand nav-brand" href="index.php">IT Asset</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link" href="assets.php">Assets</a></li>
      </ul>
      <div class="d-flex align-items-center">
        <small class="me-3 text-muted">Hello, <?=htmlspecialchars($_SESSION['user']['display_name'] ?? $_SESSION['user']['username'])?></small>
        <a class="btn btn-outline-secondary btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>
<div class="container my-4">
<?php if ($msg = flash('success')): ?>
  <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
<?php endif; ?>