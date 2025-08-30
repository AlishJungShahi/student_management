<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; include __DIR__.'/partials/header.php';
$departments = $pdo->query('SELECT * FROM departments ORDER BY dept_name')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){ check_csrf(); $name=trim($_POST['course_name']); $dept=$_POST['dept_id']??null; if($name && $dept){ $pdo->prepare('INSERT INTO courses (course_name,dept_id) VALUES (?,?)')->execute([$name,$dept]); } }
$items = $pdo->query('SELECT c.*, d.dept_name FROM courses c LEFT JOIN departments d ON d.id=c.dept_id ORDER BY c.course_name')->fetchAll();
?>
<h4>Course List</h4>
<form method="post" class="row g-2 mb-3">
  <?php csrf_field(); ?>
  <div class="col-md-5"><input class="form-control" name="course_name" placeholder="New course" required></div>
  <div class="col-md-4">
    <select class="form-select" name="dept_id" required>
      <option value="">Department</option>
      <?php foreach($departments as $d): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['dept_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-primary">Add</button></div>
</form>
<table class="table table-bordered bg-white shadow-sm">
<thead><tr><th>ID</th><th>Course</th><th>Department</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($items as $it): ?>
<tr>
  <td><?= $it['id'] ?></td><td><?= htmlspecialchars($it['course_name']) ?></td><td><?= htmlspecialchars($it['dept_name']) ?></td>
  <td><a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')" href="course_delete.php?id=<?= $it['id'] ?>">Delete</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php include __DIR__.'/partials/footer.php'; ?>
