<?php 
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Stunning Resume</title>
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
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
        padding-top: 40px;
    }
    header {
        text-align: center;
        font-size: 2.2rem;
        font-weight: bold;
        margin-bottom: 30px;
        animation: fadeInDown 1s;
        background: linear-gradient(90deg, #6a11cb, #2575fc);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .container-custom {
        background: rgba(0,0,0,0.6);
        border-radius: 15px;
        padding: 30px;
        max-width: 800px;
        margin: auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        animation: fadeInUp 1s;
    }
    h3 {
        font-size: 1.4rem;
        margin-top: 20px;
        background: linear-gradient(90deg, #ff6a00, #ee0979);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    label {
        font-weight: 500;
        margin-bottom: 5px;
    }
    .form-control {
        border-radius: 10px;
        background: rgba(255,255,255,0.1);
        color: #fff;
        border: none;
    }
    .form-control::placeholder {
        color: rgba(255,255,255,0.7);
    }
    .btn-custom {
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        border: none;
        width: 100%;
        padding: 12px;
        border-radius: 50px;
        font-weight: bold;
        margin-top: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
        color: #fff;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .btn-ai {
        background: linear-gradient(90deg, #f7971e, #ffd200);
        border: none;
        color: #333;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
    }
    .btn-ai:hover {
        transform: scale(1.05);
    }
</style>
</head>
<body>
<header class="animate__animated animate__fadeIn">🚀 Build Your Dream Resume</header>

<div class="container-custom animate__animated animate__fadeInUp">
<form action="generate_pdf.php" method="post">
    <h3>📌 Header</h3>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label><i class="fas fa-user"></i> Full Name</label>
            <input type="text" name="fullname" class="form-control" maxlength="50" placeholder="John Doe" required>
        </div>
        <div class="col-md-6 mb-3">
            <label><i class="fas fa-phone"></i> Phone</label>
            <input type="text" name="phone" class="form-control" maxlength="20" placeholder="+91-9876543210" required>
        </div>
        <div class="col-md-6 mb-3">
            <label><i class="fab fa-linkedin"></i> LinkedIn</label>
            <input type="url" name="linkedin" class="form-control" placeholder="https://linkedin.com/in/username">
        </div>
        <div class="col-md-6 mb-3">
            <label><i class="fab fa-github"></i> GitHub</label>
            <input type="url" name="github" class="form-control" placeholder="https://github.com/username">
        </div>
        <div class="col-md-12 mb-3">
            <label><i class="fas fa-globe"></i> Website</label>
            <input type="url" name="website" class="form-control" placeholder="https://yourportfolio.com">
        </div>
    </div>

    <h3>🧑‍💻 Professional Summary</h3>
    <div class="mb-3">
        <textarea name="summary" rows="3" class="form-control" maxlength="300" placeholder="Write a short, impressive summary (max 300 chars)..." required></textarea>
        <button type="button" class="btn btn-ai mt-2" onclick="suggestAI()"><i class="fas fa-magic"></i> AI Suggest</button>
    </div>

    <h3>🎓 Education</h3>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Degree</label>
            <input type="text" name="degree" class="form-control" maxlength="50" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>University</label>
            <input type="text" name="university" class="form-control" maxlength="100" required>
        </div>
        <div class="col-md-2 mb-3">
            <label>Start to End</label>
            <input type="text" name="edu_duration" class="form-control" maxlength="15" placeholder="2018–2022" required>
        </div>
        <div class="col-md-2 mb-3">
            <label>CGPA</label>
            <input type="text" name="cgpa" class="form-control" maxlength="5" required>
        </div>
    </div>

    <h3>🛠️ Technical Skills</h3>
    <textarea name="skills" rows="2" class="form-control mb-3" maxlength="200" placeholder="React, Python, Docker..." required></textarea>

    <h3>🔨 Projects</h3>
    <textarea name="projects" rows="3" class="form-control mb-3" maxlength="400" placeholder="Describe your top projects..." required></textarea>

    <h3>📜 Certifications</h3>
    <textarea name="certifications" rows="2" class="form-control mb-3" maxlength="200" placeholder="List certifications here..."></textarea>

    <h3>🏆 Achievements</h3>
    <textarea name="achievements" rows="2" class="form-control mb-3" maxlength="200" placeholder="Awards, hackathons etc."></textarea>

    <h3>🌐 Languages</h3>
    <input type="text" name="languages" class="form-control mb-3" maxlength="100" placeholder="Hindi (Fluent), English (Fluent)">

    <h3>🙋‍♂️ Personal Details</h3>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Date of Birth</label>
            <input type="text" name="dob" class="form-control" maxlength="15" placeholder="DD/MM/YYYY">
        </div>
        <div class="col-md-6 mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" maxlength="150">
        </div>
    </div>

    <button type="submit" class="btn btn-custom"><i class="fas fa-download"></i> Generate PDF Resume</button>
</form>
</div>

<script>
function suggestAI(){
    const text = "Creative software engineer with 2+ years of experience in full-stack development, passionate about user-focused apps.";
    document.querySelector('textarea[name="summary"]').value = text;
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
