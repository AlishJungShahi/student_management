<?php
session_start();

// If user is already logged in, go directly to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - Student Information System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <h1 class="mb-4">Welcome to the Student Information System</h1>
    <p class="lead">Manage students, departments, and courses with ease.</p>
    <p class="text-muted">This system provides a secure and efficient way to handle academic records.</p>
    
    <div class="mt-4">
        <a href="login.php" class="btn btn-primary btn-lg">Login to Continue</a>
    </div>
</div>

</body>
</html>
