<?php
// assets.php
$pageTitle = 'Assets';
require 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        $_POST['serial_number'],
        $_POST['model_name'],
        $_POST['purchased_date'] ?: null,
        $_POST['assigned_user_id'] ?: null,
        $_POST['previous_user'] ?: null,
        $_POST['site'] ?: null,
        $_POST['location'] ?: null,
        $_POST['purchased_for'] ?: null,
        $_POST['ram'] ?: null,
        $_POST['license_info'] ?: null,
        $_POST['notes'] ?: null
    ];
    $stmt = $pdo->prepare("INSERT INTO assets (serial_number, model_name, purchased_date, assigned_user_id, previous_user, site, location, purchased_for, ram, license_info, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute($data);
    flash('success','Asset added');
    header('Location: assets.php'); exit;
}

if ($action === 'delete' && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo->prepare("DELETE FROM assets WHERE id = ?")->execute([$id]);
    flash('success','Asset removed');
    header('Location: assets.php'); exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $data = [
        $_POST['serial_number'],
        $_POST['model_name'],
        $_POST['purchased_date'] ?: null,
        $_POST['assigned_user_id'] ?: null,
        $_POST['previous_user'] ?: null,
        $_POST['site'] ?: null,
        $_POST['location'] ?: null,
        $_POST['purchased_for'] ?: null,
        $_POST['ram'] ?: null,
        $_POST['license_info'] ?: null,
        $_POST['notes'] ?: null,
        $id
    ];
    $stmt = $pdo->prepare("UPDATE assets SET serial_number=?, model_name=?, purchased_date=?, assigned_user_id=?, previous_user=?, site=?, location=?, purchased_for=?, ram=?, license_info=?, notes=? WHERE id=?");
    $stmt->execute($data);
    flash('success','Asset updated');
    header('Location: assets.php'); exit;
}

if ($action === 'export') {
    // Export assets as CSV for Excel
    $stmt = $pdo->query("SELECT a.serial_number, a.model_name, a.purchased_date, u.username AS assigned_to, a.previous_user, a.site, a.location, a.purchased_for, a.ram, a.license_info FROM assets a LEFT JOIN users u ON a.assigned_user_id = u.id ORDER BY a.id DESC");
    $rows = $stmt->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=assets_export_'.date('Ymd_His').'.csv');

    $out = fopen('php://output','w');
    // BOM for Excel compatibility
    echo "\xEF\xBB\xBF";
    fputcsv($out, ['Serial Number','Model Name','Purchased Date','Assigned User','Previous User','Site','Location','Purchased For','RAM','License']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['serial_number'],
            $r['model_name'],
            $r['purchased_date'],
            $r['assigned_to'],
            $r['previous_user'],
            $r['site'],
            $r['location'],
            $r['purchased_for'],
            $r['ram'],
            $r['license_info']
        ]);
    }
    fclose($out);
    exit;
}
require 'header.php';

// For forms: load users for assignment
$users = $pdo->query("SELECT id, username, display_name FROM users ORDER BY username")->fetchAll();

// For listing
$rows = $pdo->query("SELECT a.*, u.display_name AS assigned_name FROM assets a LEFT JOIN users u ON a.assigned_user_id = u.id ORDER BY a.created_at DESC")->fetchAll();
?>
<div class="card card-soft p-3">
  <div class="d-flex justify-content-between">
    <h5>Assets</h5>
    <div>
      <a class="btn btn-sm btn-success" href="assets.php?action=add">Add Asset</a>
      <a class="btn btn-sm btn-outline-secondary" href="assets.php?action=export">Export (Excel)</a>
    </div>
  </div>

  <?php if ($action === 'add'): ?>
    <form method="post" class="mt-3">
      <div class="row">
        <div class="col-md-6 mb-3"><label>Serial Number</label><input name="serial_number" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label>Model Name</label><input name="model_name" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label>Purchased Date</label><input name="purchased_date" type="date" class="form-control"></div>
        <div class="col-md-6 mb-3">
          <label>Assign to (user)</label>
          <select name="assigned_user_id" class="form-select">
            <option value="">-- none --</option>
            <?php foreach($users as $u): ?>
              <option value="<?=$u['id']?>"><?=htmlspecialchars($u['display_name'] ?: $u['username'])?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6 mb-3"><label>Previous User</label><input name="previous_user" class="form-control"></div>
        <div class="col-md-6 mb-3"><label>Site</label><input name="site" class="form-control"></div>
        <div class="col-md-6 mb-3"><label>Location</label><input name="location" class="form-control"></div>
        <div class="col-md-6 mb-3"><label>Purchased For</label><input name="purchased_for" class="form-control"></div>
        <div class="col-md-6 mb-3"><label>RAM</label><input name="ram" class="form-control"></div>
        <div class="col-md-6 mb-3"><label>License</label><input name="license_info" class="form-control"></div>
        <div class="col-12 mb-3"><label>Notes</label><textarea name="notes" class="form-control"></textarea></div>
      </div>
      <div><button class="btn btn-success">Save Asset</button> <a href="assets.php" class="btn btn-link">Cancel</a></div>
    </form>

  <?php elseif ($action === 'edit' && !empty($_GET['id'])):
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM assets WHERE id = ?");
    $stmt->execute([$id]); $asset = $stmt->fetch();
    if (!$asset) { echo '<div class="alert alert-warning">Asset not found</div>'; }
  ?>
    <form method="post" class="mt-3">
      <input type="hidden" name="id" value="<?=$asset['id']?>">
      <div class="row">
        <div class="col-md-6 mb-3"><label>Serial Number</label><input name="serial_number" class="form-control" value="<?=htmlspecialchars($asset['serial_number'])?>" required></div>
        <div class="col-md-6 mb-3"><label>Model Name</label><input name="model_name" class="form-control" value="<?=htmlspecialchars($asset['model_name'])?>" required></div>
        <div class="col-md-6 mb-3"><label>Purchased Date</label><input name="purchased_date" type="date" class="form-control" value="<?=htmlspecialchars($asset['purchased_date'])?>"></div>
        <div class="col-md-6 mb-3">
          <label>Assign to (user)</label>
          <select name="assigned_user_id" class="form-select">
            <option value="">-- none --</option>
            <?php foreach($users as $u): ?>
              <option value="<?=$u['id']?>" <?= $asset['assigned_user_id']==$u['id'] ? 'selected' : '' ?>><?=htmlspecialchars($u['display_name'] ?: $u['username'])?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6 mb-3"><label>Previous User</label><input name="previous_user" class="form-control" value="<?=htmlspecialchars($asset['previous_user'])?>"></div>
        <div class="col-md-6 mb-3"><label>Site</label><input name="site" class="form-control" value="<?=htmlspecialchars($asset['site'])?>"></div>
        <div class="col-md-6 mb-3"><label>Location</label><input name="location" class="form-control" value="<?=htmlspecialchars($asset['location'])?>"></div>
        <div class="col-md-6 mb-3"><label>Purchased For</label><input name="purchased_for" class="form-control" value="<?=htmlspecialchars($asset['purchased_for'])?>"></div>
        <div class="col-md-6 mb-3"><label>RAM</label><input name="ram" class="form-control" value="<?=htmlspecialchars($asset['ram'])?>"></div>
        <div class="col-md-6 mb-3"><label>License</label><input name="license_info" class="form-control" value="<?=htmlspecialchars($asset['license_info'])?>"></div>
        <div class="col-12 mb-3"><label>Notes</label><textarea name="notes" class="form-control"><?=htmlspecialchars($asset['notes'])?></textarea></div>
      </div>
      <div><button class="btn btn-primary">Save Changes</button> <a href="assets.php" class="btn btn-link">Cancel</a></div>
    </form>

  <?php else: ?>
    <table class="table mt-3">
      <thead>
        <tr>
          <th>#</th><th>SN</th><th>Model</th><th>Assigned</th><th>Purchased</th><th>Site</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= $r['id']?></td>
          <td><?=htmlspecialchars($r['serial_number'])?></td>
          <td><?=htmlspecialchars($r['model_name'])?></td>
          <td><?=htmlspecialchars($r['assigned_name'] ?: '—')?></td>
          <td><?=htmlspecialchars($r['purchased_date'])?></td>
          <td><?=htmlspecialchars($r['site'])?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="assets.php?action=edit&id=<?=$r['id']?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="assets.php?action=delete&id=<?=$r['id']?>" onclick="return confirm('Delete asset?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>