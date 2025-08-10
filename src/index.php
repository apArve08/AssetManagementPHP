<?php
// index.php
$pageTitle = 'Dashboard';
require 'header.php';
?>
<div class="row">
  <div class="col-md-8">
    <div class="card card-soft p-3 mb-3">
      <h5>Overview</h5>
      <p class="text-muted">Quick stats</p>
      <?php
      $c1 = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
      $c2 = $pdo->query("SELECT COUNT(*) FROM assets")->fetchColumn();
      ?>
      <div class="row">
        <div class="col">
          <div class="p-3 bg-white rounded">
            <div class="text-muted small">Users</div>
            <div class="h4"><?=$c1?></div>
          </div>
        </div>
        <div class="col">
          <div class="p-3 bg-white rounded">
            <div class="text-muted small">Assets</div>
            <div class="h4"><?=$c2?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="card card-soft p-3">
      <h5>Recent assets</h5>
      <table class="table table-sm">
        <thead><tr><th>S/N</th><th>Model</th><th>Assigned</th><th>Purchased</th></tr></thead>
        <tbody>
        <?php
          $stmt = $pdo->query("SELECT a.serial_number, a.model_name, a.purchased_date, u.display_name FROM assets a LEFT JOIN users u ON a.assigned_user_id = u.id ORDER BY a.created_at DESC LIMIT 8");
          while ($r = $stmt->fetch()):
        ?>
          <tr>
            <td><?=htmlspecialchars($r['serial_number'])?></td>
            <td><?=htmlspecialchars($r['model_name'])?></td>
            <td><?=htmlspecialchars($r['display_name'] ?: '—')?></td>
            <td><?=htmlspecialchars($r['purchased_date'])?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <h6>Quick actions</h6>
      <a href="assets.php?action=add" class="btn btn-primary btn-sm mb-2">Add Asset</a>
      <?php if (is_admin()): ?>
        <a href="users.php?action=add" class="btn btn-outline-primary btn-sm mb-2">Add User</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>