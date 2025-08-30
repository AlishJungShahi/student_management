<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; include __DIR__.'/partials/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf(); $name=trim($_POST['dept_name']); if($name){ $pdo->prepare('INSERT INTO departments (dept_name) VALUES (?)')->execute([$name]); } }
$items = $pdo->query('SELECT * FROM departments ORDER BY dept_name')->fetchAll();
?>
<h4>Department List</h4>
<form method="post" class="row g-2 mb-3">
  <?php csrf_field(); ?>
  <div class="col-md-6"><input class="form-control" name="dept_name" placeholder="New department" required></div>
  <div class="col-md-2"><button class="btn btn-primary">Add</button></div>
</form>
<table class="table table-bordered bg-white shadow-sm">
<thead><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($items as $it): ?>
<tr>
  <td><?= $it['id'] ?></td><td><?= htmlspecialchars($it['dept_name']) ?></td>
  <td><a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" href="dept_delete.php?id=<?= $it['id'] ?>">Delete</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php include __DIR__.'/partials/footer.php'; ?>
