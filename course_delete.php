<?php require_once __DIR__.'/db.php'; require_once __DIR__.'/auth.php';
$id = $_GET['id'] ?? null; if($id){ $pdo->prepare('DELETE FROM courses WHERE id=?')->execute([$id]); }
header('Location: courses.php');