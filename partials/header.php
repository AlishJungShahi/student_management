<?php require_once __DIR__.'/../config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIS - PHP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{background:#f4f5f7;}
.sidebar{width:260px; position:fixed; top:0; bottom:0; left:0; background:#2b2f3a; color:#fff; padding:20px;}
.sidebar a{color:#cfd3da; text-decoration:none; display:block; padding:8px 0;}
.sidebar a.active, .sidebar a:hover{color:#fff;}
.content{margin-left:280px; padding:20px;}
.card-icon{font-size:28px;}
</style>
</head>
<body>
<div class="sidebar">
  <h4 class="mb-4">SIS - PHP</h4>
  <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php' ? 'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
  <div class="mt-3 small text-uppercase text-secondary">Students</div>
  <a href="student_form.php"><i class="bi bi-person-plus me-2"></i>New Student</a>
  <a href="students.php"><i class="bi bi-people me-2"></i>Student List</a>
  <div class="mt-3 small text-uppercase text-secondary">Maintenance</div>
  <a href="departments.php"><i class="bi bi-building me-2"></i>Department List</a>
  <a href="courses.php"><i class="bi bi-journal-text me-2"></i>Course List</a>
  <div class="mt-3 small text-uppercase text-secondary">Admin</div>
  <a href="users.php"><i class="bi bi-person-gear me-2"></i>User List</a>
  <a href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
  <hr>
  <?php if(isset($_SESSION['user'])): ?>
    <div class="small mb-2">Logged in as <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></div>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  <?php else: ?>
    <a href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a>
  <?php endif; ?>
</div>
<div class="content">
<nav class="navbar bg-white rounded shadow-sm mb-3">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">Student Information System - Admin</span>
  </div>
</nav>
