<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; include __DIR__.'/partials/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf(); $u=trim($_POST['username']); $p=$_POST['password']??''; if($u && $p){ $hash=password_hash($p, PASSWORD_BCRYPT); $pdo->prepare('INSERT INTO users (username,password,role) VALUES (?,?,?)')->execute([$u,$hash,'admin']); } }
$items = $pdo->query('SELECT id, username, role, created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<h4>User List</h4>
<form method="post" class="row g-2 mb-3">
  <?php csrf_field(); ?>
  <div class="col-md-4"><input class="form-control" name="username" placeholder="new admin username" required></div>
  <div class="col-md-4"><input type="password" class="form-control" name="password" placeholder="password" required></div>
  <div class="col-md-2"><button class="btn btn-primary">Add Admin</button></div>
</form>
<table class="table table-bordered bg-white shadow-sm">
<thead><tr><th>ID</th><th>Username</th><th>Role</th><th>Created</th></tr></thead>
<tbody>
<?php foreach($items as $it): ?>
<tr><td><?= $it['id'] ?></td><td><?= htmlspecialchars($it['username']) ?></td><td><?= htmlspecialchars($it['role']) ?></td><td><?= $it['created_at'] ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__.'/partials/footer.php'; ?>
