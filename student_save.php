<?php
require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php'; check_csrf();
$id = $_POST['id'] ?? null;
$data = [$_POST['name'], $_POST['email'] ?? null, $_POST['phone'] ?? null, $_POST['department_id'] ?? null, $_POST['course_id'] ?? null, $_POST['academic_year'] ?? null];
if ($id) {
  $data[] = $id;
  $stmt = $pdo->prepare('UPDATE students SET name=?, email=?, phone=?, department_id=?, course_id=?, academic_year=? WHERE id=?');
  $stmt->execute($data);
} else {
  $stmt = $pdo->prepare('INSERT INTO students (name,email,phone,department_id,course_id,academic_year) VALUES (?,?,?,?,?,?)');
  $stmt->execute($data);
}
header('Location: students.php');