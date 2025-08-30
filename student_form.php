<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; include __DIR__.'/partials/header.php';
$id = $_GET['id'] ?? null;
$student = ['name'=>'','email'=>'','phone'=>'','department_id'=>'','course_id'=>'','academic_year'=>''];
if($id){
  $stmt = $pdo->prepare('SELECT * FROM students WHERE id=?'); $stmt->execute([$id]); $student = $stmt->fetch();
}
$departments = $pdo->query('SELECT * FROM departments ORDER BY dept_name')->fetchAll();
$courses = $pdo->query('SELECT * FROM courses ORDER BY course_name')->fetchAll();
?>
<h4><?= $id? 'Edit':'New' ?> Student</h4>
<form method="post" action="student_save.php" class="bg-white p-3 rounded shadow-sm">
  <?php csrf_field(); ?>
  <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input class="form-control" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input class="form-control" name="email" type="email" value="<?= htmlspecialchars($student['email']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Phone</label>
      <input class="form-control" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Department</label>
      <select class="form-select" name="department_id" required>
        <option value="">--select--</option>
        <?php foreach($departments as $d): ?>
          <option value="<?= $d['id'] ?>" <?= $d['id']==$student['department_id']?'selected':'' ?>><?= htmlspecialchars($d['dept_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Course</label>
      <select class="form-select" name="course_id" required>
        <option value="">--select--</option>
        <?php foreach($courses as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id']==$student['course_id']?'selected':'' ?>><?= htmlspecialchars($c['course_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Academic Year</label>
      <input class="form-control" name="academic_year" placeholder="e.g., 2024" value="<?= htmlspecialchars($student['academic_year']) ?>">
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-success">Save</button>
    <a href="students.php" class="btn btn-secondary">Cancel</a>
  </div>
</form>
<?php include __DIR__.'/partials/footer.php'; ?>
