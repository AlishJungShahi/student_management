<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; include __DIR__.'/partials/header.php';
$counts = [
  'departments' => $pdo->query('SELECT COUNT(*) c FROM departments')->fetch()['c'] ?? 0,
  'courses' => $pdo->query('SELECT COUNT(*) c FROM courses')->fetch()['c'] ?? 0,
  'students' => $pdo->query('SELECT COUNT(*) c FROM students')->fetch()['c'] ?? 0,
  'academics' => $pdo->query('SELECT COUNT(*) c FROM students')->fetch()['c'] ?? 0
];
?>
<div class="row g-3">
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body d-flex align-items-center">
      <i class="bi bi-buildings card-icon me-3"></i>
      <div><div>Total Departments</div><div class="fs-4 fw-bold"><?= $counts['departments'] ?></div></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body d-flex align-items-center">
      <i class="bi bi-journal-text card-icon me-3" style="color:#0d6efd"></i>
      <div><div>Total Courses</div><div class="fs-4 fw-bold"><?= $counts['courses'] ?></div></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body d-flex align-items-center">
      <i class="bi bi-people-fill card-icon me-3" style="color:#ffc107"></i>
      <div><div>Students</div><div class="fs-4 fw-bold"><?= $counts['students'] ?></div></div>
    </div></div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body d-flex align-items-center">
      <i class="bi bi-file-earmark-text card-icon me-3" style="color:#20c997"></i>
      <div><div>Student Academics</div><div class="fs-4 fw-bold"><?= $counts['academics'] ?></div></div>
    </div></div>
  </div>
</div>
<div class="mt-4">
  <img src="https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d?w=1200" class="img-fluid rounded shadow-sm" alt="banner">
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
