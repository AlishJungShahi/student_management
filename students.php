<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; include __DIR__.'/partials/header.php';
$students = $pdo->query('SELECT s.*, d.dept_name, c.course_name FROM students s
  LEFT JOIN departments d ON d.id=s.department_id
  LEFT JOIN courses c ON c.id=s.course_id
  ORDER BY s.id DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Student List</h4>
  <a href="student_form.php" class="btn btn-primary"><i class="bi bi-plus"></i> New Student</a>
</div>
<table class="table table-striped table-bordered bg-white shadow-sm">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Course</th><th>Year</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach($students as $s): ?>
    <tr>
      <td><?= $s['id'] ?></td>
      <td><?= htmlspecialchars($s['name']) ?></td>
      <td><?= htmlspecialchars($s['email']) ?></td>
      <td><?= htmlspecialchars($s['dept_name']) ?></td>
      <td><?= htmlspecialchars($s['course_name']) ?></td>
      <td><?= htmlspecialchars($s['academic_year']) ?></td>
      <td>
        <a class="btn btn-sm btn-outline-secondary" href="student_form.php?id=<?= $s['id'] ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete student?')" href="student_delete.php?id=<?= $s['id'] ?>">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__.'/partials/footer.php'; ?>
