<?php
// users.php
$pageTitle = 'Users';
require 'config.php';
if (!is_admin()) {
    echo '<div class="alert alert-danger">Only admin can manage users.</div>';
    require 'footer.php'; exit;
}

$action = $_GET['action'] ?? '';
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $display_name = trim($_POST['display_name']);
    $password = $_POST['password'] ?: 'password';
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    $hash = hash('sha256', $password);
    $stmt = $pdo->prepare("INSERT INTO users (username, display_name, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $display_name, $hash, $role]);
    flash('success','User created');
    header('Location: users.php'); exit;
}
if ($action === 'delete' && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Prevent deleting self
    if ($id === $_SESSION['user']['id']) {
        flash('success','Cannot delete logged in user.');
    } else {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        flash('success','User deleted');
    }
    header('Location: users.php'); exit;
}
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $display_name = trim($_POST['display_name']);
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    $stmt = $pdo->prepare("UPDATE users SET display_name = ?, role = ? WHERE id = ?");
    $stmt->execute([$display_name, $role, $id]);
    if (!empty($_POST['password'])) {
        $hash = hash('sha256', $_POST['password']);
        $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$hash, $id]);
    }
    flash('success','User updated');
    header('Location: users.php'); exit;
}
require 'header.php';

// list users
$users = $pdo->query("SELECT id, username, display_name, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<div class="card card-soft p-3">
  <div class="d-flex justify-content-between">
    <h5>Users</h5>
    <a href="users.php?action=add" class="btn btn-sm btn-primary">Add User</a>
  </div>

  <?php if ($action === 'add'): ?>
    <form method="post" class="mt-3">
      <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label>Display name</label><input name="display_name" class="form-control"></div>
      <div class="mb-3"><label>Password</label><input name="password" class="form-control" placeholder="default: password"></div>
      <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-select"><option value="user">User</option><option value="admin">Admin</option></select>
      </div>
      <div><button class="btn btn-success">Create</button> <a href="users.php" class="btn btn-link">Cancel</a></div>
    </form>
  <?php elseif ($action === 'edit' && !empty($_GET['id'])):
    $id = (int)$_GET['id'];
    $u = $pdo->prepare("SELECT id, username, display_name, role FROM users WHERE id = ?");
    $u->execute([$id]); $u = $u->fetch();
    if (!$u) { echo '<div class="alert alert-warning">User not found</div>'; }
  ?>
    <form method="post" class="mt-3">
      <input type="hidden" name="id" value="<?= $u['id']?>">
      <div class="mb-3"><label>Username</label><input class="form-control" value="<?=htmlspecialchars($u['username'])?>" disabled></div>
      <div class="mb-3"><label>Display name</label><input name="display_name" class="form-control" value="<?=htmlspecialchars($u['display_name'])?>"></div>
      <div class="mb-3"><label>New password (leave blank to keep)</label><input name="password" class="form-control"></div>
      <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-select">
          <option value="user" <?= $u['role']==='user' ? 'selected' : '' ?>>User</option>
          <option value="admin" <?= $u['role']==='admin' ? 'selected' : '' ?>>Admin</option>
        </select>
      </div>
      <div><button class="btn btn-primary">Save</button> <a href="users.php" class="btn btn-link">Cancel</a></div>
    </form>
  <?php else: ?>
    <table class="table mt-3">
      <thead><tr><th>#</th><th>Username</th><th>Display</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($users as $row): ?>
        <tr>
          <td><?= $row['id']?></td>
          <td><?=htmlspecialchars($row['username'])?></td>
          <td><?=htmlspecialchars($row['display_name'])?></td>
          <td><?=htmlspecialchars($row['role'])?></td>
          <td><?=htmlspecialchars($row['created_at'])?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="users.php?action=edit&id=<?=$row['id']?>">Edit</a>
            <?php if ($row['id'] != $_SESSION['user']['id']): ?>
              <a class="btn btn-sm btn-outline-danger" href="users.php?action=delete&id=<?=$row['id']?>" onclick="return confirm('Delete user?')">Delete</a>
            <?php else: ?>
              <span class="text-muted small">current</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>