<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php';
$id = $_GET['id'] ?? null; if($id){ $stmt=$pdo->prepare('DELETE FROM students WHERE id=?'); $stmt->execute([$id]); }
header('Location: students.php');