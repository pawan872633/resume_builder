<?php
session_start();
include 'includes/db.php';

// check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// fetch user name from DB
$user_id = $_SESSION['user_id'];
$sql = "SELECT name FROM users WHERE id='$user_id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$name = $row['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - Resume Builder</title>
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}
.dashboard-card {
    background: rgba(0,0,0,0.5);
    border-radius: 20px;
    padding: 40px;
    max-width: 400px;
    width: 100%;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    text-align: center;
    animation: fadeInUp 1s;
}
h1 {
    font-size: 2rem;
    margin-bottom: 20px;
    background: linear-gradient(90deg, #6a11cb, #2575fc);
    -webkit-background-clip: text;
    background-clip: text; /* ✅ Added standard property for compatibility */
    -webkit-text-fill-color: transparent;
    font-weight: bold;
}
.btn-custom {
    background: linear-gradient(90deg, #6a11cb, #2575fc);
    border: none;
    width: 100%;
    padding: 12px;
    border-radius: 50px;
    font-weight: bold;
    color: #fff;
    margin-top: 10px;
    transition: transform 0.2s;
}
.btn-custom:hover {
    transform: scale(1.05);
}
</style>
</head>
<body>

<div class="dashboard-card animate__animated animate__fadeIn">
    <h1>🚀 Welcome, <?php echo htmlspecialchars($name); ?>!</h1>
    <p class="mb-4">Create and manage your professional resumes with ease.</p>
    <a href="resume_form.php" class="btn btn-custom mb-2"><i class="fas fa-plus-circle"></i> Create New Resume</a>
    <a href="logout.php" class="btn btn-custom"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
