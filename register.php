<?php 
include 'includes/db.php';
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Resume Builder</title>
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
    body {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1519389950473-47ba0277781c') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
    }
    .container-custom {
        max-width: 450px;
        background: rgba(0,0,0,0.7);
        border-radius: 15px;
        padding: 30px;
        margin: 60px auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        animation: fadeInUp 1s;
    }
    header {
        text-align: center;
        font-size: 2rem;
        margin-top: 40px;
        font-weight: bold;
        background: linear-gradient(90deg, #6a11cb, #2575fc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .btn-custom {
        background: linear-gradient(90deg, #6a11cb, #2575fc);
        border: none;
        width: 100%;
        padding: 10px;
        border-radius: 50px;
        font-weight: bold;
        color: #fff;
        transition: transform 0.2s;
    }
    .btn-custom:hover {
        transform: scale(1.05);
    }
    .form-control {
        border-radius: 50px;
        background: rgba(255,255,255,0.1);
        border: none;
        color: #fff;
    }
    .form-control::placeholder {
        color: rgba(255,255,255,0.6);
    }
    label {
        margin-bottom: 5px;
        font-weight: 500;
    }
</style>
</head>
<body>

<header class="animate__animated animate__fadeIn">📝 Create Your Account</header>

<div class="container-custom animate__animated animate__zoomIn">
<form method="post" action="register_process.php">
    <h3 class="mb-4 text-center">🔒 Register</h3>
    <div class="mb-3">
        <label><i class="fas fa-user"></i> Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
    </div>
    <div class="mb-3">
        <label><i class="fas fa-envelope"></i> Email</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
    </div>
    <div class="mb-3">
        <label><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" class="form-control" placeholder="Choose a secure password" required>
    </div>
    <button type="submit" class="btn btn-custom"><i class="fas fa-user-plus"></i> Register</button>
    <p class="mt-3 text-center">Already have an account? 
       <a href="login.php" style="color:#66d9ef;">Login here</a>
    </p>
</form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
